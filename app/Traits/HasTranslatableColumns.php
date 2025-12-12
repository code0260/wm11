<?php

namespace App\Traits;

use Illuminate\Support\Facades\Schema;

trait HasTranslatableColumns
{
    /**
     * Get the translatable column name, with fallback if columns don't exist yet
     *
     * @param string $table
     * @param string $locale
     * @return string
     */
    protected function getTranslatableColumn(string $table, string $locale): string
    {
        $desiredColumn = $locale === 'ar' ? 'name_ar' : 'name_en';
        
        // Check if the column exists in the table
        if (Schema::hasColumn($table, $desiredColumn)) {
            return $desiredColumn;
        }
        
        // Fallback to 'name' if translatable columns don't exist yet
        if (Schema::hasColumn($table, 'name')) {
            return 'name';
        }
        
        // Ultimate fallback to 'id'
        return 'id';
    }
}
