<?php

use App\Models\User;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Naykel\Gotime\Livewire\BaseIndex;
use Naykel\Gotime\Traits\Filterable;

function filterableIndex(array $filterableFields = []): object
{
    $index = new class
    {
        use Filterable;

        public array $filterableFields = [];
        public array $filterOptions = ['role' => ['mode' => 'multi']];

        public function sql(): string
        {
            return $this->applyFilters(User::query())->toRawSql();
        }
    };

    $index->filterableFields = $filterableFields;

    return $index;
}

it('replaces the value of a single filter', function () {
    $index = filterableIndex();

    $index->setFilter('status', 'draft');
    $index->setFilter('status', 'published');

    expect($index->filters)->toBe(['status' => 'published']);
});

it('adds and removes multi filter values', function () {
    $index = filterableIndex();

    $index->setFilter('role', 'admin');

    expect($index->filters)->toBe(['role' => ['admin']]);

    $index->setFilter('role', 'editor');
    $index->setFilter('role', 'admin');

    expect($index->filters)->toBe(['role' => ['editor']]);

    $index->setFilter('role', 'editor');

    expect($index->filters)->toBe([]);
});

it('ignores columns that are not listed', function () {
    $index = filterableIndex(['status']);
    $index->filters = ['status' => 'draft', 'email' => 'a@b.test'];

    expect($index->sql())->toContain('"status"')->not->toContain('"email"');
});

it('filters nothing when no columns are listed', function () {
    $index = filterableIndex();
    $index->filters = ['email' => 'a@b.test'];

    expect($index->sql())->not->toContain('"email"');
});

it('limits date ranges to created_at and listed columns', function (string $column, bool $applied) {
    $index = filterableIndex(['status', 'updated_at']);
    $index->filters = ['date_range' => 'today', 'date_range_column' => $column];

    expect(str_contains($index->sql(), "\"{$column}\""))->toBe($applied);
})->with([
    'created_at' => ['created_at', true],
    'listed column' => ['updated_at', true],
    'unlisted column' => ['email_verified_at', false],
]);

it('does nothing when removing a value from a filter that is not set', function () {
    $index = filterableIndex();

    $index->clearFilter('status', 'draft');

    expect($index->filters)->toBe([]);
});

it('does not let the browser change the filterable fields', function () {
    config(['resources.thing' => ['index' => ['filterableFields' => ['status']]]]);

    $component = new class extends BaseIndex
    {
        protected function configKey(): string
        {
            return 'thing';
        }

        public function render(): string
        {
            return '<div></div>';
        }
    };

    Livewire::test($component::class)->set('filterableFields', []);
})->throws(CannotUpdateLockedPropertyException::class);
