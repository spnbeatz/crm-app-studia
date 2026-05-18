<?php

require_once __DIR__ . '/../Models/Calendar.php';
require_once __DIR__ . '/../Requests/VisitRequest.php';
require_once __DIR__ . '/../Services/NotificationService.php';

class CalendarService
{
    public static function createVisit(array $post): void
    {
        $data = VisitRequest::fromPost($post);

        $success = Calendar::create($data);

        NotificationService::flash(
            $success ? 'success' : 'error',
            $success ? "Pomyślnie utworzono wizytę - {$data['purpose']}" : "Błąd przy dodawaniu wizyty"
        );

        if (!$success) {
            throw new Exception("Błąd przy dodawaniu wizyty");
        }
    }

    public static function updateVisit(array $post): void
    {
        $id = (int) ($post['id'] ?? 0);
        $data = VisitRequest::fromPost($post);

        $success = Calendar::update($id, $data);

        NotificationService::flash(
            $success ? 'success' : 'error',
            $success ? "Pomyślnie zaktualizowano wizytę - {$data['purpose']}" : "Błąd podczas aktualizacji wizyty"
        );
        if (!$success) {
            throw new Exception("Błąd podczas aktualizacji wizyty");
        }
    }

    public static function deleteVisit(int $id): bool
    {
        if (!$id) {
            NotificationService::flash("error", "Nieprawidłowe ID wizyty");
            redirect($_SESSION['current_route']);
            exit;
        }
        $success = Calendar::delete($id);

        NotificationService::flash(
            $success ? 'success' : 'error',
            $success ? "Wizyta o numerze id {$id} została usunięta" : "Nie udało się usunąć wizyty"
        );
    }

    public static function updateStatus(int $id, string $status): bool
    {
        return Calendar::updateStatus($id, $status);
    }

    public static function fetchDayVisits(string $date, int $userId): array
    {
        return Calendar::fetchDayVisits($date, $userId);
    }

    public static function fetchMonthVisits(string $dateFrom, string $dateTo): array
    {
        return Calendar::fetchMonthVisits($dateFrom, $dateTo);
    }
}