<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'totalEmployees' => $this->resource['totalEmployees'] ?? 0,
            'activeEmployees' => $this->resource['activeEmployees'] ?? 0,
            'permanentCount' => $this->resource['permanentCount'] ?? 0,
            'contractCount' => $this->resource['contractCount'] ?? 0,
            'incompleteDocuments' => $this->resource['incompleteDocuments'] ?? 0,
            'contractEndingSoon' => $this->resource['contractEndingSoon'] ?? 0,
        ];
    }
}