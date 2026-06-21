<?php

namespace App\Jobs;

use App\Exceptions\ErrorDtoFactory;
use App\Exceptions\Type\ApiError;
use App\Jobs\Middleware\RateLimiterForEdis;
use App\Models\Contract;
use App\Models\EdisInfo;
use App\Models\Supply;
use App\Models\User;
use App\Services\Edis\EdisService;
use App\Services\Measure\StorageMeasureService;
use Edistribucion\EdisClient;
use Edistribucion\EdisError;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ReadMeasureFromEDISAndStore implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected Contract $contract;
    protected Supply $supply;
    protected ?\DateTimeImmutable $startDate;
    protected ?\DateTimeImmutable $endDate;
    protected EdisService $edisService;
    protected StorageMeasureService $storageService;
    protected User $user;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        User                $user,
        Contract            $contract,
        Supply              $supply,
        ?\DateTimeImmutable $startDate = null,
        ?\DateTimeImmutable $endDate = null
    )
    {
        $this->user = $user->withoutRelations();
        $this->contract = $contract->withoutRelations();
        $this->supply = $supply->withoutRelations();
        $this->startDate = $startDate;
        $this->endDate = $endDate;

    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws EdisError|ApiError
     * @throws \Exception
     */
    public function handle(StorageMeasureService $storageService)
    {
        $this->storageService = $storageService;

        $this->edisService = new EdisService(
            new EdisClient(
                $this->user->edis->username,
                $this->user->edis->password,
            )
        );

        if (!$this->startDate && !$this->endDate) {
            Log::info("Start reading measures for a single day");
            $measures = $this->edisService->getMeasure($this->contract->atrId);
        } else {
            Log::info("Start reading measures interval");
            $measures = $this->edisService->getMeasureInterval(
                internalId: $this->contract->atrId,
                startDate: $this->startDate,
                endDate: $this->endDate
            );
        }

        Log::debug($measures);

        if ($measures) {
            $this->storageService->storage($measures, $this->user, $this->supply);
        } else {
            throw new ApiError([ErrorDtoFactory::noMeasureFounded()]);
        }
    }

    public function middleware(): array
    {
        return [
            //new RateLimiterForEdis
        ];
    }
}
