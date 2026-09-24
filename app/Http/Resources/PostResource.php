<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'image' => $this->when(
                $this->image,
                Storage::url($this->image)
            ),
            'title' => $this->title,
            'text' => $this->text,
        ];
    }
}
