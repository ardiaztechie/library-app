<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'book_id' => $this->book_id,
            'user_id' => $this->user_id,
            'book' => $this->book ? $this->book->title : 'Unknown Book',
            'user' => $this->user ? $this->user->name : 'Unknown User',
            'borrow_date' => $this->created_at ? $this->created_at->format('Y-m-d') : null,
        ];
        
    }
}
