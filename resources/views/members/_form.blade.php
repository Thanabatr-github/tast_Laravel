@php $isEdit = isset($member); @endphp

<article>
    <form method="post" enctype="multipart/form-data"
        action="{{ $isEdit ? route('members.update', $member) : route('members.store') }}">
        @csrf @if ($isEdit)
            @method('PUT')
        @endif

        <label>คำนำหน้าชื่อ
            <select name="title" required>
                @foreach (['นาย', 'นาง', 'นางสาว'] as $t)
                    <option value="{{ $t }}" @selected(old('title', $member->title ?? '') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            @error('title')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </label>

        <div class="grid">
            <label>ชื่อ
                <input type="text" name="first_name" value="{{ old('first_name', $member->first_name ?? '') }}"
                    required>
                @error('first_name')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </label>
            <label>นามสกุล
                <input type="text" name="last_name" value="{{ old('last_name', $member->last_name ?? '') }}"
                    required>
                @error('last_name')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <label>วันเดือนปีเกิด (ค.ศ.)
            <input type="date" name="birthdate" id="birthdate"
                value="{{ old('birthdate', isset($member) ? optional($member->birthdate)->format('Y-m-d') : '') }}"
                required>
            @error('birthdate')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </label>

        <label>อายุ (คำนวณอัตโนมัติ)
            <input type="text" id="age" value="{{ isset($member) ? $member->age ?? '' : '' }}" readonly>
        </label>

        <label>รูปภาพโปรไฟล์
            <input type="file" name="profile_image" accept="image/*" @if (!$isEdit)  @endif>
            @error('profile_image')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </label>

        @if ($isEdit && $member->profile_image)
            <img class="img-ava" src="{{ $member->profile_image_url }}" alt="">
        @endif

        <div>
            <button type="submit">{{ $isEdit ? 'บันทึกการแก้ไข' : 'บันทึก' }}</button>
            {{-- <a href="{{ route('members.index') }}" role="button" class="secondary">กลับ</a> --}}
        </div>
    </form>
</article>

<script>
    const birth = document.getElementById('birthdate');
    const ageEl = document.getElementById('age');

    function calcAge() {
        if (!birth?.value) {
            ageEl.value = '';
            return;
        }
        const b = new Date(birth.value);
        const t = new Date();
        let age = t.getFullYear() - b.getFullYear();
        const m = t.getMonth() - b.getMonth();
        if (m < 0 || (m === 0 && t.getDate() < b.getDate())) age--;
        ageEl.value = age >= 0 ? age : '';
    }
    birth?.addEventListener('change', calcAge);
    birth?.addEventListener('input', calcAge);
    calcAge();
</script>
