<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', '')); 
        $sort = $request->input('sort', 'updated_desc');

        $query = Member::query();

        // ค้นหาจากชื่อหรือสกุล (LIKE)
        if ($q !== '') {
            $query->where(function ($qq) use ($q) {
                $qq->where('first_name', 'like', "%{$q}%")
                ->orWhere('last_name', 'like', "%{$q}%");
            });
        }

        // เรียงลำดับ
        if ($sort === 'age_desc' || $sort === 'age_asc') {
            $dir = $sort === 'age_desc' ? 'DESC' : 'ASC';

            if (DB::getDriverName() === 'mysql') {
                $query->orderByRaw("TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) {$dir}");
            } else {
                $query->orderBy('birthdate', $sort === 'age_desc' ? 'asc' : 'desc');
            }
        } else {
            $query->orderBy('updated_at', 'desc');
        }

        $members = $query->paginate(10)->withQueryString();

        return view('members.index', [
            'members' => $members,
            'q'       => $q,
            'sort'    => $sort,
        ]);
    }

    public function ageReport(Request $request)
    {
        $members = \App\Models\Member::query()
            ->whereNotNull('birthdate')
            ->select('birthdate')
            ->get();

        $labels = range(0, 100);
        $counts = array_fill(0, 101, 0);

        foreach ($members as $m) {
            $age = $m->age;
            if ($age !== null && $age >= 0 && $age <= 100) {
                $counts[(int)$age]++;
            }
        }

        return view('members.age_report', [
            'labels' => $labels,   
            'totals' => $counts,  
        ]);
    }

    public function create()
    {
        $titles = ['นาย', 'นาง', 'นางสาว'];
        return view('members.create', compact('titles'));
    }

    public function store(Request $request)
    {
        $title = (string) $request->input('title', '');
        $title = preg_replace('/[\x{200B}\x{FEFF}]/u', '', $title);
        $title = trim($title);
        $request->merge(['title' => $title]);

        $data = $request->validate([
            'title'         => ['required', 'string', 'max:50'], 
            'first_name'    => ['required', 'string', 'max:100'],
            'last_name'     => ['required', 'string', 'max:100'],
            'birthdate'     => ['required', 'date'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        Member::create($data);

        return redirect()->route('members.index')->with('ok', 'บันทึกเรียบร้อย');
    }

    public function edit(Member $member)
    {
        $titles = ['นาย', 'นาง', 'นางสาว'];
        return view('members.edit', compact('member', 'titles'));
    }

    public function update(Request $request, Member $member)
    {
    
        $title = (string) $request->input('title', '');
        $title = preg_replace('/[\x{200B}\x{FEFF}]/u', '', $title);
        $title = trim($title);
        $request->merge(['title' => $title]);

        $data = $request->validate([
            'title'         => ['required', 'string', 'max:50'],
            'first_name'    => ['required', 'string', 'max:100'],
            'last_name'     => ['required', 'string', 'max:100'],
            'birthdate'     => ['required', 'date'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('profile_image')) {
            if ($member->profile_image) {
                Storage::disk('public')->delete($member->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $member->update($data);

        return redirect()->route('members.index')->with('ok', 'อัปเดตเรียบร้อย');
    }

    public function destroy(Member $member)
    {
        if ($member->profile_image) {
            Storage::disk('public')->delete($member->profile_image);
        }
        $member->delete();

        return back()->with('ok', 'ลบเรียบร้อย');
    }
}
