<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DocumentationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Display documentation index
     */
    public function index()
    {
        $docsPath = base_path('docs');
        $files = collect(File::files($docsPath))
            ->filter(function ($file) {
                return $file->getExtension() === 'md';
            })
            ->map(function ($file) {
                return [
                    'name' => $file->getFilename(),
                    'title' => $this->getDocTitle($file->getPathname()),
                    'path' => $file->getFilename(),
                    'size' => $file->getSize(),
                    'modified' => date('Y-m-d H:i:s', $file->getMTime())
                ];
            })
            ->sortBy('title');

        return view('documentation.index', compact('files'));
    }

    /**
     * Display specific documentation
     */
    public function show($filename)
    {
        $filePath = base_path("docs/{$filename}");
        
        if (!File::exists($filePath)) {
            abort(404, 'Documentation not found');
        }

        $content = File::get($filePath);
        $title = $this->getDocTitle($filePath);
        
        // Convert markdown to HTML (basic conversion)
        $htmlContent = $this->markdownToHtml($content);

        return view('documentation.show', compact('htmlContent', 'title', 'filename'));
    }

    /**
     * Get documentation title from content
     */
    private function getDocTitle($filePath)
    {
        $content = File::get($filePath);
        $lines = explode("\n", $content);
        
        foreach ($lines as $line) {
            if (preg_match('/^#\s+(.+)$/', trim($line), $matches)) {
                return $matches[1];
            }
        }
        
        return basename($filePath, '.md');
    }

    /**
     * Convert markdown to HTML (basic conversion)
     */
    private function markdownToHtml($markdown)
    {
        $html = $markdown;
        
        // Headers
        $html = preg_replace('/^### (.*$)/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^## (.*$)/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^# (.*$)/m', '<h1>$1</h1>', $html);
        
        // Bold
        $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);
        
        // Italic
        $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);
        
        // Code blocks
        $html = preg_replace('/```(\w+)?\n(.*?)\n```/s', '<pre><code class="language-$1">$2</code></pre>', $html);
        $html = preg_replace('/`(.*?)`/', '<code>$1</code>', $html);
        
        // Lists
        $html = preg_replace('/^\* (.*$)/m', '<li>$1</li>', $html);
        $html = preg_replace('/^- (.*$)/m', '<li>$1</li>', $html);
        $html = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $html);
        
        // Links
        $html = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2">$1</a>', $html);
        
        // Paragraphs
        $html = preg_replace('/\n\n/', '</p><p>', $html);
        $html = '<p>' . $html . '</p>';
        
        return $html;
    }

    /**
     * Download documentation as PDF
     */
    public function download($filename)
    {
        $filePath = base_path("docs/{$filename}");
        
        if (!File::exists($filePath)) {
            abort(404, 'Documentation not found');
        }

        return response()->download($filePath, $filename);
    }
} 