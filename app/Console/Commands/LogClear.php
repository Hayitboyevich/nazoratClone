<?php

namespace App\Console\Commands;

use App\Enums\ObjectStatusEnum;
use App\Models\Article;
use App\Services\CameraService;
use Illuminate\Console\Command;

class LogClear extends Command
{
    protected $signature = 'log:clear';
    protected $description = 'Send objects to external API';


    public function handle()
    {
//        File::put(storage_path('logs/laravel.log'), '');
//        $this->info('Log files have been cleared!');

//        Redis::connection()->del('bodycameras');


        $cameraService = app(CameraService::class);

        Article::query()
            ->where('object_status_id', ObjectStatusEnum::PROGRESS)
            ->select('id')
            ->chunkById(500, function ($articles) use ($cameraService) {
                foreach ($articles as $article) {
                    try {
                        $cameraService->getBodyCamera($article->id);
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            });






    }
}
