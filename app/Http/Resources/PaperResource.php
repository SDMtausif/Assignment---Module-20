<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaperResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'authors' => $this->authors, 'year' => $this->year, 'venue' => $this->venue, 'doi' => $this->doi, 'url' => $this->url, 'reading_status' => $this->reading_status, 'added_by' => $this->added_by];
    }
}
