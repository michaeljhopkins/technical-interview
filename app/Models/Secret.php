<?php

namespace App\Models;

    use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class Secret {
        public function user(): BelongsTo
        {
        return $this->belongsTo(User::class);
        }

        protected function casts(): array
        {
        return [
        'read_at' => 'datetime',
        ];
        }
    }
