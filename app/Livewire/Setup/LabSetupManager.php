<?php

namespace App\Livewire\Setup;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\LabSetupRegistry;

/**
 * Generic CRUD manager for the Investigation → Setup dictionary pages.
 *
 * The entity (URL slug) drives everything via LabSetupRegistry: table name,
 * form fields, list columns and searchable fields. One component serves every
 * setup page — Allergy, Analyzer, Reagent, Specimen, TAT, Units, ...
 */
class LabSetupManager extends Component
{
    use WithPagination;

    public string $entity = '';

    public string $search = '';
    public int $perPage = 15;

    public bool $showModal = false;
    public ?int $itemId = null;
    public array $form = [];

    protected $queryString = ['search' => ['except' => '']];

    public function mount(string $entity): void
    {
        $this->entity = $entity;
        LabSetupRegistry::get($entity); // 404 for unknown slugs
        $this->resetForm();
    }

    public function getConfig(): array
    {
        return LabSetupRegistry::get($this->entity);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function getItemsProperty()
    {
        $config = $this->getConfig();

        $query = LabSetupRegistry::query($this->entity);

        if ($this->search !== '' && !empty($config['search'])) {
            $query->where(function ($q) use ($config) {
                foreach ($config['search'] as $i => $col) {
                    $q->where($col, 'like', '%' . $this->search . '%', $i === 0 ? 'and' : 'or');
                }
            });
        }

        $query->orderByDesc('updated_at');

        return $query->paginate($this->perPage);
    }

    public function getOptionMapsProperty(): array
    {
        $maps = [];
        foreach ($this->getConfig()['fields'] as $key => $field) {
            if (($field['type'] ?? '') === 'select') {
                $maps[$key] = LabSetupRegistry::optionMap($field);
            }
        }

        return $maps;
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->itemId = null;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $item = LabSetupRegistry::query($this->entity)->findOrFail($id);
        $this->itemId = $id;
        $this->form = collect($item->getAttributes())
            ->except(['id', 'created_at', 'updated_at'])
            ->map(fn ($v) => (string) $v)
            ->all();
        $this->showModal = true;
    }

    public function save(): void
    {
        $config = $this->getConfig();

        // Livewire validates public properties by their full path, so nested
        // form fields must be keyed as form.<field>.
        $rules = [];
        foreach ($config['fields'] as $key => $field) {
            $rule = ['nullable', 'string'];
            if (($field['type'] ?? '') === 'number') {
                $rule = ['nullable', 'numeric'];
            }
            if (($field['type'] ?? '') === 'toggle') {
                $rule = ['nullable', 'boolean'];
            }
            if (!empty($field['required'])) {
                $rule[] = 'required';
            }
            $rules['form.' . $key] = $rule;
        }

        // Livewire's validate() returns nested array properties keyed by the
        // top-level property (form), not flattened dot keys.
        $validated = $this->validate($rules)['form'] ?? [];

        $data = [];
        foreach ($config['fields'] as $key => $field) {
            $value = $validated[$key] ?? null;

            if (($field['type'] ?? '') === 'toggle') {
                $data[$key] = in_array($value, [true, '1', 1, 'true', 'on'], true);
                continue;
            }

            // Omit empty numerics so the column default (e.g. display_order=0)
            // applies instead of inserting explicit NULL into NOT NULL columns.
            if (($field['type'] ?? '') === 'number' && ($value === '' || $value === null)) {
                continue;
            }

            $data[$key] = ($value === '' || $value === null) ? null : $value;
        }

        $query = LabSetupRegistry::query($this->entity);
        if ($this->itemId) {
            $query->findOrFail($this->itemId)->update($data);
        } else {
            $query->create($data);
        }

        $this->dispatch('show-toast', ['type' => 'success', 'message' => ucfirst($config['label']) . ' saved successfully.']);
        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleActive(int $id): void
    {
        $item = LabSetupRegistry::query($this->entity)->findOrFail($id);
        $item->update(['active' => !(bool) $item->active]);
    }

    public function delete(int $id): void
    {
        try {
            LabSetupRegistry::query($this->entity)->findOrFail($id)->delete();
            $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Deleted successfully.']);
        } catch (\Exception $e) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Cannot delete: ' . $e->getMessage()]);
        }
    }

    public function resetForm(): void
    {
        $this->form = [];
        $config = $this->getConfig();
        foreach ($config['fields'] as $key => $field) {
            // Toggle fields default to true so newly-created dictionary records
            // start active (matches the column default); the checkbox renders
            // checked and save() stores a truthy value.
            $this->form[$key] = (($field['type'] ?? '') === 'toggle') ? true : '';
        }
    }

    public function render()
    {
        return view('livewire.setup.lab-setup-manager', [
            'config' => $this->getConfig(),
            'items' => $this->items,
            'optionMaps' => $this->optionMaps,
        ]);
    }
}
