<?php

namespace App\Http\Services;

use App\Models\Complaint;

class ComplaintService
{
    public function createComplaint(array $data)
    {
        $resposne = [];
        // Logic to create a complaint
        $complaint = Complaint::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'type' => $data['type'],
            'priority' => $data['priority'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'address_text' => $data['address_text'],
            'user_id' => $data['user_id'],
            'agency_id' => $data['agency_id'],
        ]);
        // response data
        $resposne =  [
            'status' => true,
            'message' => 'Complaint created successfully',
            'data' => $complaint,
            'status_code' => 201,
        ];
        return $resposne;
    }
}
