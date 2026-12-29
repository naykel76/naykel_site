<?php

use App\Models\User;
use Naykel\Gotime\Traits\Sortable;

function sortableIndex(array $sortableColumns = []): object
{
    $index = new class
    {
        use Sortable;

        public array $sortableColumns = [];
        public ?string $sortColumn = 'name';
        public string $sortDirection = 'asc';
        public ?string $defaultSortColumn = 'name';

        public function sql(): string
        {
            return $this->applySorting(User::query())->toRawSql();
        }
    };

    $index->sortableColumns = $sortableColumns;

    return $index;
}

it('sorts by a listed column', function () {
    $index = sortableIndex(['email']);

    $index->sortBy('email');

    expect($index->sql())->toContain('order by "email" asc');
});

it('ignores a click on a column that is not listed', function () {
    $index = sortableIndex(['email']);

    $index->sortBy('password');

    expect($index->sortColumn)->toBe('name');
});

it('uses the default sort when an unlisted column is set directly', function () {
    $index = sortableIndex(['email']);
    $index->sortColumn = 'password';

    expect($index->sql())->toContain('order by "name" asc');
});

it('sorts any column when none are listed', function () {
    $index = sortableIndex();

    $index->sortBy('password');

    expect($index->sql())->toContain('order by "password"');
});

it('falls back to ascending for an unknown direction', function () {
    $index = sortableIndex();
    $index->sortDirection = 'sideways';

    expect($index->sql())->toContain('order by "name" asc');
});
