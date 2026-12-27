<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Customer;
use Illuminate\View\View;

class CustomerCrud extends Component
{
    public array $customers = [];
    public string $name = '';
    public string $phone = '';
    public ?int $customerId = null;
    public bool $isOpen = false;

    protected array $rules = [
        'name' => 'required|min:3',
        'phone' => 'nullable|numeric|digits_between:9,15',
    ];

    public function render(): View
    {
        $this->customers = Customer::latest()->get()->toArray();
        return view('livewire.customer-crud')->layout('components.layouts.app')
            ->slot('content');
    }

    public function create(): void
    {
        $this->resetInputFields();
        $this->isOpen = true;
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
    }

    private function resetInputFields(): void
    {
        $this->name = '';
        $this->phone = '';
        $this->customerId = null;
    }

    public function store(): void
    {
        $this->validate();

        Customer::updateOrCreate(['id' => $this->customerId], [
            'name' => $this->name,
            'phone' => $this->phone,
        ]);

        session()->flash('message', $this->customerId ? 'Taarifa za mteja zimesasishwa!' : 'Mteja mpya amesajiliwa kikamilifu!');
        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit(int $id): void
    {
        $customer = Customer::findOrFail($id);
        $this->customerId = $id;
        $this->name = $customer->name;
        $this->phone = $customer->phone ?? '';
        $this->isOpen = true;
    }

    public function delete(int $id): void
    {
        Customer::find($id)->delete();
        session()->flash('message', 'Mteja amefutwa kwenye orodha.');
    }
}
