<?php

class VisitRequest
{
    public static function fromPost(array $post): array
    {
        return [
            'client_id' => (int) ($post['client_id'] ?? 0),
            'visit_date' => trim($post['visit_date'] ?? ''),
            'purpose' => trim($post['purpose'] ?? ''),
            'notes' => trim($post['notes'] ?? ''),
            'status' => $post['status'] ?? 'planowana',
        ];
    }
}