<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    private const DEFAULT_DIVISIONS = [
        'Fullstack Developer',
        'Media Kreatif',
        'RC News',
        'Event',
        'Public Relations',
        'Community Development',
    ];

    public function index(): View
    {
        $members = $this->orderedMembers();
        $groupedMembers = $members->groupBy('divisi');

        return view('team.index', compact('members', 'groupedMembers'));
    }

    public function core(): View
    {
        $members = $this->orderedMembers();
        $divisions = $this->resolveDivisions($members->groupBy('divisi'));

        $pembinaMembers = $members
            ->filter(fn ($m) => strcasecmp(trim((string) $m->jabatan), 'Pembina') === 0)
            ->values();

        $mentorMembers = $members
            ->filter(fn ($m) => strcasecmp(trim((string) $m->jabatan), 'Mentor') === 0)
            ->sortBy(function ($m) use ($divisions) {
                $pos = array_search($m->divisi, $divisions, true);
                return $pos === false ? count($divisions) : $pos;
            })
            ->values();

        $coreTeamMembers = $pembinaMembers->merge($mentorMembers)->unique('id')->values();

        return view('team.core', compact('pembinaMembers', 'mentorMembers', 'coreTeamMembers'));
    }

    public function show(string $slug): View
    {
        $members = $this->orderedMembers();
        $groupedMembers = $members->groupBy('divisi');
        $divisions = $this->resolveDivisions($groupedMembers);

        $divisionName = collect($divisions)->first(fn ($name) => Str::slug($name) === $slug);
        abort_if($divisionName === null, 404);

        $divMembers = $groupedMembers->get($divisionName, collect());

        $divMentors = $divMembers
            ->filter(fn ($m) => strcasecmp(trim((string) $m->jabatan), 'Mentor') === 0)
            ->values();

        $divCoordinators = $divMembers
            ->filter(fn ($m) => strcasecmp(trim((string) $m->jabatan), 'Koordinator') === 0)
            ->values();

        $divRegularMembers = $divMembers
            ->reject(fn ($m) => in_array(strtolower(trim((string) $m->jabatan)), ['pembina', 'mentor', 'koordinator'], true))
            ->values();

        $divisionTiers = collect([$divMentors, $divCoordinators, $divRegularMembers])
            ->filter(fn ($tier) => $tier->isNotEmpty())
            ->values();

        return view('team.show', compact('divisionName', 'divMembers', 'divisionTiers'));
    }

    private function orderedMembers(): Collection
    {
        return Member::orderByRaw("FIELD(divisi, 'Umum') DESC")
            ->orderByRaw("FIELD(jabatan, 'Pembina', 'Ketua', 'Mentor', 'Koordinator', 'Anggota')")
            ->orderBy('nama')
            ->get();
    }

    private function resolveDivisions(Collection $groupedMembers): array
    {
        $extraDivisions = $groupedMembers->keys()
            ->reject(fn ($name) => blank($name) || in_array($name, array_merge(['Umum', 'Tim Inti'], self::DEFAULT_DIVISIONS), true))
            ->values()
            ->all();

        return array_merge(self::DEFAULT_DIVISIONS, $extraDivisions);
    }
}
