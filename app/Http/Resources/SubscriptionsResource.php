<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if ($this->resource instanceof \App\Models\Package) {
            // إذا كان الاشتراك هو باكدج، أرجع اسم الباكدج فقط
            return [
                'id'            => $this->id,
                'title'          => $this->title,
                'price'         => $this->after_price ?? $this->price,
                'type'          => 'package',
                'subscribed_at' => $this->pivot->created_at ?? null,
            ];
        } else {
            return [
                'id'                => $this->id,
                'title'              => $this->title ?? $this->title,
                'price'             => $this->after_price ?? $this->price,
                'type_course'       => $this->type,
                'subscribed_at'     => $this->pivot->created_at ?? null,
                '_used'            => $this->pivot->coupon ?? null,
                'type'              => $this->pivot->type,
            ];
        }
    }
}
