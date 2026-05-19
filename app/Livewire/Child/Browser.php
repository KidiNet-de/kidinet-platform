<?php

namespace App\Livewire\Child;

use App\Models\ChildProfile;
use App\Models\DomainWhitelist;
use Livewire\Component;

class Browser extends Component
{
    public ChildProfile $activeChild;

    public $url = '';

    public $searchQuery = '';

    public $allowlistedDomains = [];

    public $currentView = 'home'; // home, browsing, blocked

    public $blockedUrl = '';

    public function mount(ChildProfile $activeChild)
    {
        $this->activeChild = $activeChild;
        $this->loadAllowlist();
    }

    public function loadAllowlist()
    {
        $this->allowlistedDomains = DomainWhitelist::where('family_id', $this->activeChild->family_id)
            ->pluck('domain')
            ->toArray();
    }

    public function navigate()
    {
        if (empty(trim($this->url))) {
            return;
        }

        $url = strtolower($this->url);
        if (! str_starts_with($url, 'http')) {
            $url = 'https://'.$url;
        }

        $host = parse_url($url, PHP_URL_HOST);
        
        if ($this->isAllowlisted($host)) {
            $this->activeChild->activityLogs()->create([
                'activity_type' => 'browse_site',
                'metadata' => ['url' => $url, 'host' => $host],
            ]);
            $this->currentView = 'browsing';
        } else {
            $this->blockedUrl = $url;
            $this->currentView = 'blocked';
            $this->activeChild->activityLogs()->create([
                'activity_type' => 'browse_blocked',
                'metadata' => ['url' => $url, 'host' => $host],
            ]);
        }
    }

    public function search()
    {
        if (empty(trim($this->searchQuery))) {
            return;
        }

        $this->activeChild->activityLogs()->create([
            'activity_type' => 'search',
            'metadata' => ['query' => $this->searchQuery],
        ]);

        // In a real app, we'd redirect to a safe search engine or internal search results.
        // For now, we'll just simulate it.
        $this->url = "https://www.google.com/search?q=" . urlencode($this->searchQuery);
        $this->navigate();
    }

    protected function isAllowlisted($host)
    {
        foreach ($this->allowlistedDomains as $domain) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                return true;
            }
        }

        return false;
    }

    public function resetBrowser()
    {
        $this->currentView = 'home';
        $this->url = '';
        $this->searchQuery = '';
    }

    public function render()
    {
        return view('livewire.child.browser');
    }
}
