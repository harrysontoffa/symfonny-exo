<?php

namespace App\Service;

use App\DTO\DashboardStatsDTO;
use App\Repository\BookRepository;
use App\Repository\CategoryRepository;
use App\Repository\UserRepository;

class StatisticsService
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly UserRepository $userRepository,
    ) {}

    public function getDashboardStats(): DashboardStatsDTO
    {
        $totalBooks = $this->bookRepository->countBooks();
        $reservedBooks = $this->bookRepository->countReservedBooks();
        $unreservedBooks = $this->bookRepository->countUnreservedBooks();
        $totalReservations = $this->bookRepository->countReservation();
        $totalUsers = $this->userRepository->countUsers();
        $totalCategories = $this->categoryRepository->countCategories();
        if ($totalBooks > 0) {
            $reservationRate = round(($reservedBooks / $totalBooks) * 100, 2);
        } else {
            $reservationRate = 0.0;
        }

        $booksByCategory = $this->bookRepository->countBooksByCategory();
        $topReservedBooks = $this->bookRepository->findTopReservedBooks(1);
        return new DashboardStatsDTO(
            $totalBooks,
            $reservedBooks,
            $unreservedBooks,
            $totalReservations,
            $totalUsers,
            $totalCategories,
            $reservationRate,
            $booksByCategory,
            $topReservedBooks
        );
    }
}
