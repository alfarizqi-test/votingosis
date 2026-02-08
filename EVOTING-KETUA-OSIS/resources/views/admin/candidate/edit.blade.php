@extends('layouts.admin')
@section('content')
    <div class="w-sm flex flex-col p-5 mx-3 gap-5 lg:mx-auto lg:w-lg">
        <div class="mx-auto text-center">
            <div class="p-5 rounded-lg bg-[#DB2424] mx-auto text-white w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-vote h-8 w-8 text-primary-foreground">
                    <path d="m9 12 2 2 4-4"></path>
                    <path d="M5 7c0-1.1.9-2 2-2h10a2 2 0 0 1 2 2v12H5V7Z"></path>
                    <path d="M22 19H2"></path>
                </svg>
            </div>
            <h1 class="font-black text-2xl my-2">Edit</h1>
            <p class="text-gray-600">Edit Kandidat Ketua OSIS</p>
        </div>

        <form action="{{ route('admin.candidates.update', $candidate->id) }}" method="POST"
            class="p-5 rounded-xl shadow-xl bg-white flex flex-col gap-5">
            @method('PUT')
            @csrf
            <div>
                <h1 class="font-black text-xl my-2">Edit Kandidat</h1>
                <p class="text-gray-600">Masukkan data kandidat baru</p>
            </div>

            <input type="hidden" value="{{ old('total_votes', $candidate->total_votes) }}" name="total_votes">

            <div>
                <label class="text-sm" for="name">Nama Lengkap</label>
                <input type="text" name="name" placeholder="Nama Lengkap" required
                    class="w-full bg-[#FAFAFA] p-2 border border-gray-200 rounded-md"
                    value="{{ old('name', $candidate->name) }}" />
                @error('name')
                    <span class="text-red-600">{{ $message }}</span>
                @enderror
            </div>


            <div>
                <label class="text-sm" for="candidate_number">Nomor Kandidat</label>
                <input type="number" name="candidate_number" placeholder="Nomor Kandidat" required
                    value="{{ old('candidate_number', $candidate->candidate_number) }}"
                    class="w-full
                    bg-[#FAFAFA] p-2 border border-gray-200 rounded-md" />
                @error('candidate_number')
                    <span class="text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="text-sm" for="vision">Visi</label>
                <input type="text" name="vision" placeholder="Visi Kandidat" required
                    class="w-full bg-[#FAFAFA] p-2 border border-gray-200 rounded-md"
                    value="{{ old('vision', $candidate->vision) }}" />
                @error('vision')
                    <span class="text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="text-sm" for="misission">Misi </label>
                <textarea name="misision" placeholder="Misi Kandidat" required
                    class="w-full bg-[#FAFAFA] p-2 border border-gray-200
                rounded-md" cols="30" rows="5"
                    value="{{ old('mission', $candidate->mission) }}"></textarea>
                @error('mission')
                    <span class="text-red-600">{{ $message }}</span>
                @enderror
            </div>


            <button type="submit"
                class="py-3 w-full rounded-xl bg-[#DB2424] hover:bg-[#DB2424]/80 transition-colors text-white flex items-center font-semibold justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-arrow-right mr-2 h-4 w-4">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
                Tambah Kandidat
            </button>


        </form>
    </div>
@endsection
