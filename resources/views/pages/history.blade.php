@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto bg-white p-6 rounded shadow-md">
        <h2 class="text-2xl font-bold mb-2">Recent Attempts</h2>
        @if($items->isEmpty())
            <div class="text-gray-700">No records.</div>
        @else
            <table class="min-w-full border text-center mt-2">
                <thead>
                <tr class="bg-gray-100">
                    <th class="px-2 py-1">Number</th>
                    <th class="px-2 py-1">Result</th>
                    <th class="px-2 py-1">Winnings</th>
                    <th class="px-2 py-1">Date</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($items as $h)
                    <tr>
                        <td class="px-2 py-1">{{ $h->number }}</td>
                        <td class="px-2 py-1">
                            <span class="font-semibold {{ $h->win ? 'text-green-700' : 'text-red-700' }}">
                                {{ $h->win ? 'Win' : 'Lose' }}
                            </span>
                        </td>
                        <td class="px-2 py-1">{{ $h->win_amount }}</td>
                        <td class="px-2 py-1">{{ $h->created_at->format('d.m.Y H:i') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
        <a href="{{ route('link.show', $token) }}"
           class="inline-block mt-4 text-blue-600 hover:underline">
            Back to link &larr;
        </a>
    </div>
@endsection
