<?php

namespace App\DTO\Responses;

use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'content'     => $this->content,
            'source'      => $this->source,
            'author'      => $this->author,
            'category'    => $this->category,
            'url'         => $this->url,
            'image_url'   => $this->image_url,
            'published_at'=> $this->published_at,

            // relationship examples if needed
            // 'tags'      => TagResource::collection($this->whenLoaded('tags')),
        ];
    }
}
