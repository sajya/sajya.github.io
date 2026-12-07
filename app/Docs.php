<?php

namespace App;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravelsu\Highlight\CommonMark\HighlightExtension;
use League\CommonMark\Extension\FrontMatter\Data\SymfonyYamlFrontMatterParser;
use League\CommonMark\Extension\FrontMatter\FrontMatterParser;
use League\CommonMark\Extension\FrontMatter\Input\MarkdownInputWithFrontMatter;

class Docs
{
    protected string $path;

    public function __construct(string $path)
    {
        $this->path = "/$path.md";
    }

    public function view(string $view): View
    {
        $page = $this->read();

        $currentPath = $this->path === '/index.md' ? '/docs' : '/docs'.Str::beforeLast($this->path, '.md');

        $all = collect($page->getFrontMatter())->merge([
            'content' => Str::markdown(
                $page->getContent(),
                extensions: [new HighlightExtension]
            ),
            'currentPath' => $currentPath,
        ]);

        return view($view, $all);
    }

    public function markdown(): string
    {
        $page = $this->read();
        $title = $page->getFrontMatter()['title'];

        return "# {$title}\n\n".rtrim($page->getContent())."\n";
    }

    private function read(): MarkdownInputWithFrontMatter
    {
        $source = Storage::disk('docs')->get($this->path);

        abort_if($source === null, 404);

        return (new FrontMatterParser(new SymfonyYamlFrontMatterParser))->parse($source);
    }
}
