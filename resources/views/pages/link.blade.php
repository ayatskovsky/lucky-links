@extends('layouts.app')

@section('content')
    <div class="flex justify-around gap-6">
        <div class="flex-1 mx-auto bg-white p-6 rounded shadow-md">
            <h2 class="text-2xl font-bold mb-2">Your unique link is {{ $luckyLink->is_active? 'active': 'inactive'}}
                !</h2>
            <div class="text-gray-700 mb-4 flex justify-between">
                <span class="font-bold">Status:</span>
                <x-lucky-link-status-toggle
                    :isActive="$luckyLink->is_active"
                    :token="$luckyLink->token"
                />
            </div>

            <div class="mb-2 flex justify-between">
                <span class="font-bold">Available until: </span>
                <span>{{ $luckyLink->expires_at->format('d.m.Y') }}</span>
            </div>
            @if(isset($generatedLink))
                <div class="bg-gray-100 p-6">
                    <h3 class="text-2xl font-bold">Generated link!</h3>
                    <a href="{{ route('link.show', $generatedLink->token) }}"
                        class="text-blue-600 hover:text-blue-400"
                    >
                        {{route('link.show', $generatedLink->token)}}
                    </a>
                    <div class="mb-2 flex justify-between">
                        <span class="font-bold">Available until: </span>
                        <span>{{ $luckyLink->expires_at->format('d.m.Y') }}</span>
                    </div>
                </div>
            @else
            <form method="POST" action="{{ route('link.generate', $luckyLink->token) }}" id="generateTokenForm">
                @csrf
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition cursor-pointer">
                    Generate link
                </button>
            </form>
            @endif
        </div>

        <div class="max-w-lg mx-auto bg-white p-6 rounded shadow-md flex flex-col justify-between">
            <h2 class="text-2xl font-bold">Try your luck!</h2>
            <form method="POST" action="{{ route('link.feeling-lucky', $luckyLink->token) }}" id="luckyForm">
                @csrf
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition cursor-pointer">
                    Imfeelinglucky!
                </button>
            </form>
            <div id="luckyResult"></div>
            <a href="{{ route('link.history', $luckyLink->token) }}"
               class="inline-block mt-4 text-blue-600 hover:underline">
                History
            </a>
        </div>
    </div>

    <script>
        document.getElementById('luckyForm').addEventListener('submit', function (e) {
            e.preventDefault();
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    console.log(data);
                    let res = `<div>Drawn number: <span class="font-bold">${data.number}</span></div>`;
                    res += `<div>Result: <span class="font-bold">${data.result}</span></div>`;
                    if (data.result === 'Win') res += `<div>Winnings: <span class="font-bold">${data.win_amount}</span></div>`;
                    document.getElementById('luckyResult').innerHTML = res;
                });
        });
    </script>
@endsection
