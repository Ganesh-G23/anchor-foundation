<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\BookPage;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\File;

class ExtractPdfPages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pdf:extract-pages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extract PDF pages as PNG images';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $anyInProcess = Book::where('extraction_in_process', 1)->exists();

        if ($anyInProcess) {
            $this->info("Another extraction is in process. Please try again later.");
            return Command::SUCCESS;
        }

        $books = Book::where('pages_extracted', 0)->get();

        foreach ($books as $book) {
            $book->update([
                'extraction_in_process' => 1
            ]);

            $pageCount = 0;

            $pdfPath = storage_path("app/public/uploads/books/pdf/{$book->pdf_file}");

            if (!file_exists($pdfPath)) {
                $book->update(['extraction_in_process' => 0]);
                $this->error("PDF not found: {$pdfPath}");
                continue;
            }

            // $pageCount = (int) exec("pdftk {$pdfPath} dump_data | grep NumberOfPages | awk '{print $2}'");

            $outputDir = storage_path(
                "app/public/uploads/books/pages/{$book->slug}"
            );

            if (!is_dir($outputDir)) {
                mkdir($outputDir, 0755, true);
            }

            $process = new Process([
                'pdftoppm',
                '-png',
                '-r',
                '200',
                $pdfPath,
                $outputDir . '/page'
            ]);

            $process->setTimeout(3600);
            $process->run();

            if (!$process->isSuccessful()) {
                $book->update(['extraction_in_process' => 0]);
                $this->error($process->getErrorOutput());
                continue;
            }

            $pageCount = $book->total_pages ?? 0;

            $files = collect(File::files($outputDir))
                ->filter(function ($file) {
                    return str_ends_with($file->getFilename(), '.png');
                })
                ->sortBy(function ($file) {
                    if (preg_match('/page-?(\d+)\.png$/', $file->getFilename(), $m)) {
                        return (int) $m[1];
                    }
                    return 0;
                })
                ->values();

            foreach ($files as $index => $file) {

                if (preg_match('/page-?(\d+)\.png$/', $file->getFilename(), $matches)) {

                    BookPage::create([
                        'book_id'    => $book->id,
                        'page_file'  => "uploads/books/pages/{$book->slug}/" . $file->getFilename(),
                    ]);
                }
            }

            $book->update([
                'pages_extracted' => 1,
                'extraction_in_process' => 0
            ]);

            $this->info("Extracted pages for: {$book->title}");
        }

        return Command::SUCCESS;
    }
}
