<?php

namespace App\Services\UserRegistration;

use App\DTO\DtoInterface;
use App\DTO\LuckyLinkCreateDto;
use App\Models\LuckyLink;
use App\Repositories\LuckyLink\LuckyLinkRepositoryInterface;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

final readonly class UserRegistrationService implements UserRegistrationServiceInterface
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected LuckyLinkRepositoryInterface $linkRepository,
    ) {}

    public function generateLink(DtoInterface $dto): LuckyLink
    {
        return DB::transaction(function () use ($dto) {
            $user = $this->userRepository->create($dto);

            return $this->linkRepository->create(
                LuckyLinkCreateDto::fromArray(['user_id' => $user->id])
            );
        });
    }
}
