<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * Список постов.
     */
    public function index(Request $request)
    {
        $q = $request->query('q');
        $posts = Post::when($q, function($query, $q){
            $query->where('title', 'like', "%{$q}%")
                  ->orWhere('body', 'like', "%{$q}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->withQueryString();

        return view('posts.index', compact('posts','q'));
    }

    /**
     * Форма создания поста.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Сохранение нового поста.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|max:5120', // до 5 MB
        ]);

        $data['user_id'] = auth()->id();
        $data['slug'] = \Str::slug($data['title']) . '-' . \Str::random(5);

        if ($request->hasFile('image')) {
    $file = $request->file('image');
    $filename = time() . '_' . $file->getClientOriginalName();
    $path = $file->storeAs('public/posts', $filename);

    // Правильный путь к файлу
    $fullPath = storage_path('app/' . $path);
    
    // Обработка изображения
    $this->processImage($fullPath);

    $data['image'] = 'posts/' . $filename;
}

        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Пост создан');
    }

    /**
     * Показ конкретного поста.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Форма редактирования поста.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Обновление поста.
     */
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $data['slug'] = \Str::slug($data['title']) . '-' . \Str::random(5);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::delete('public/' . $post->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/posts', $filename);

            // Обработка изображения с помощью PHP GD
            $this->processImage(storage_path('app/' . $path));

            $data['image'] = 'posts/' . $filename;
        }

        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Пост обновлён');
    }

    /**
     * Удаление поста.
     */
    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id()) abort(403);

        if ($post->image) {
            Storage::delete('public/' . $post->image);
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Пост удалён');
    }

    /**
     * Обработка изображения с помощью PHP GD
     */
    private function processImage($imagePath)
    {
        // Получаем информацию о изображении
        $imageInfo = getimagesize($imagePath);
        $mimeType = $imageInfo['mime'];
        
        // Создаем изображение в зависимости от типа
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($imagePath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($imagePath);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($imagePath);
                break;
            default:
                return false; // Неподдерживаемый формат
        }
        
        if (!$image) {
            return false;
        }
        
        // Получаем текущие размеры
        $originalWidth = imagesx($image);
        $originalHeight = imagesy($image);
        
        // Вычисляем новые размеры с сохранением пропорций
        $targetWidth = 1200;
        $targetHeight = 600;
        
        // Создаем новое изображение
        $resizedImage = imagecreatetruecolor($targetWidth, $targetHeight);
        
        // Заполняем фон белым цветом (для PNG с прозрачностью)
        $white = imagecolorallocate($resizedImage, 255, 255, 255);
        imagefill($resizedImage, 0, 0, $white);
        
        // Вычисляем соотношения сторон
        $originalRatio = $originalWidth / $originalHeight;
        $targetRatio = $targetWidth / $targetHeight;
        
        // Масштабируем и обрезаем изображение
        if ($originalRatio > $targetRatio) {
            // Широкое изображение - обрезаем по ширине
            $newHeight = $targetHeight;
            $newWidth = $originalWidth * ($targetHeight / $originalHeight);
            $cropX = ($newWidth - $targetWidth) / 2;
            $cropY = 0;
        } else {
            // Высокое изображение - обрезаем по высоте
            $newWidth = $targetWidth;
            $newHeight = $originalHeight * ($targetWidth / $originalWidth);
            $cropX = 0;
            $cropY = ($newHeight - $targetHeight) / 2;
        }
        
        // Копируем и масштабируем изображение
        imagecopyresampled(
            $resizedImage, $image,
            -$cropX, -$cropY, 0, 0,
            $newWidth, $newHeight,
            $originalWidth, $originalHeight
        );
        
        // Сохраняем обработанное изображение
        switch ($mimeType) {
            case 'image/jpeg':
                imagejpeg($resizedImage, $imagePath, 90);
                break;
            case 'image/png':
                imagepng($resizedImage, $imagePath, 9);
                break;
            case 'image/gif':
                imagegif($resizedImage, $imagePath);
                break;
            case 'image/webp':
                imagewebp($resizedImage, $imagePath, 90);
                break;
        }
        
        // Освобождаем память
        imagedestroy($image);
        imagedestroy($resizedImage);
        
        return true;
    }
}