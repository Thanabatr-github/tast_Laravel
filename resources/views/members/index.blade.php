@extends('layout')

@section('content')
    <h3>รายการสมาชิก</h3>

    <form method="GET" action="{{ route('members.index') }}" class="grid" style="align-items:end; gap:0.75rem">
        <label>ค้นหา (ชื่อ/นามสกุล) <input type="search" name="q"
                placeholder="พิมพ์ชื่อหรือนามสกุล..."value="{{ $q ?? '' }}"> </label>
        <label> เรียงลำดับ <select name="sort">
                <option value="updated_desc" @selected(($sort ?? '') === 'updated_desc')>ปรับปรุงล่าสุด</option>
                <option value="age_desc" @selected(($sort ?? '') === 'age_desc')>อายุ: มาก → น้อย (แก่มากก่อน)</option>
                <option value="age_asc" @selected(($sort ?? '') === 'age_asc')>อายุ: น้อย → มาก (เด็กก่อน)</option>
                <div class="grid" style="align-items:end;">
            </select> </label> <button type="submit">ค้นหา</button>
        <a href="{{ route('members.index') }}" role="button" class="secondary">ล้าง</a>
        </div>
    </form>

    @if (($q ?? '') !== '')
        <p>ผลการค้นหา: "{{ $q }}" — พบ {{ $members->total() }} รายการ</p>
    @endif

    <div class="grid" style="align-items:center; margin:.5rem 0 1rem 0">
        <div>
            <strong>ทั้งหมด {{ number_format($members->total()) }} รายชื่อ</strong>
            <span class="secondary">
                — แสดง {{ $members->firstItem() ?? 0 }}–{{ $members->lastItem() ?? 0 }}
            </span>
        </div>
        <div style="text-align:right">
            หน้า {{ $members->currentPage() }} / {{ $members->lastPage() }}
        </div>
    </div>


    <table role="grid">
        <thead>
            <tr>
                <th>รูป</th>
                <th>คำนำหน้า</th>
                <th>ชื่อ-นามสกุล</th>
                <th>วันเกิด(ค.ศ.)</th>
                <th>อายุ</th>
                <th>ปรับปรุงล่าสุด</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $m)
                <tr>
                    <td><img class="img-ava" src="{{ $m->profile_image_url }}" alt=""></td>
                    <td>{{ $m->title }}</td>
                    <td>{{ $m->first_name }} {{ $m->last_name }}</td>
                    <td>{{ $m->birthdate?->format('Y-m-d') }}</td>
                    <td>{{ $m->age ?? '-' }}</td>
                    <td>{{ $m->updated_at->format('Y-m-d H:i:s') }}</td>
                    <td style="white-space:nowrap">
                        <a href="{{ route('members.edit', $m) }}">แก้ไข</a>
                        <form action="{{ route('members.destroy', $m) }}" method="post" style="display:inline">
                            @csrf @method('DELETE')
                            <button
                                style="background:#dc3545; color:white; border:none; padding:0.5rem 1rem; border-radius:4px; cursor:pointer;"
                                onclick="return confirm('ลบสมาชิกนี้?')">
                                ลบ
                            </button>

                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">— ไม่พบข้อมูล —</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $members->onEachSide(1)->links() }}
@endsection
