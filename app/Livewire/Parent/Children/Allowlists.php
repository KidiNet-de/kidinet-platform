<?php

namespace App\Livewire\Parent\Children;

use Livewire\Component;

class Allowlists extends Component
{
    public $newDomain = '';

    public function getDomainsProperty()
    {
        return auth()->user()->family->domainWhitelists()->latest()->get();
    }

    public function addDomain()
    {
        $this->validate([
            'newDomain' => ['required', 'string', 'max:255', 'unique:domain_whitelists,domain,NULL,id,family_id,'.auth()->user()->family_id],
        ]);

        auth()->user()->family->domainWhitelists()->create([
            'domain' => $this->newDomain,
        ]);

        $this->reset('newDomain');

        flux()->toast(text: __('Domain added to family allowlist.'), variant: 'success');
    }

    public function removeDomain($id)
    {
        $domain = auth()->user()->family->domainWhitelists()->findOrFail($id);
        $domain->delete();

        flux()->toast(text: __('Domain removed.'), variant: 'warning');
    }

    public function render()
    {
        return view('livewire.parent.children.allowlists');
    }
}
