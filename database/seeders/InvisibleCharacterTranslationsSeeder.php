<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Tools\ToolContentSynchronizer;
use Illuminate\Database\Seeder;

/**
 * Creates the Spanish, Portuguese (Portugal) and Portuguese (Brazil) versions of the Invisible Character tool, or
 * updates them, from database/seeders/data/invisible-character.{locale}.json. Keys not in the file (icons, images)
 * keep their values.
 * Running it again overwrites admin edits to the keys the file contains.
 */
class InvisibleCharacterTranslationsSeeder extends Seeder
{
    /** @var array<int, string> */
    public const LOCALES = ['es', 'pt', 'br'];

    public function run(ToolContentSynchronizer $synchronizer): void
    {
        $parent = $synchronizer->recordFor('invisible-character');

        foreach (self::LOCALES as $locale) {
            /** @var array{settings: array{name: string, slug: string, meta_title: string, meta_description: string}, content: array<string, string>} $translation */
            $translation = json_decode((string) file_get_contents(database_path("seeders/data/invisible-character.{$locale}.json")), true, flags: JSON_THROW_ON_ERROR);

            $child = $parent->children()->where('locale', $locale)->first();

            if ($child === null) {
                $child = $synchronizer->createChild($parent, [...$translation['settings'], 'locale' => $locale, 'status' => Tool::STATUS_PUBLISHED]);
            } else {
                $child->update($translation['settings']);
                $synchronizer->addMissingFields($child);
            }

            foreach ($translation['content'] as $key => $value) {
                $child->contentFields()->where('key', $key)->update(['value' => $value]);
            }
        }
    }
}
