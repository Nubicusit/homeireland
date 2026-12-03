@extends('layouts.panel.main')

@section('content')
    <main class="container py-4">
        <h1>My Slots</h1>

        <section aria-labelledby="purchased-slots">
            <h2 id="purchased-slots">Purchased Slots</h2>
            @if($Purchased_slot->isEmpty())
                <p>You have not purchased any slots.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Plan</th>
                                <th scope="col">Total</th>
                                <th scope="col">Used</th>
                                <th scope="col">Remaining</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($Purchased_slot as $slot)
                                <tr>
                                    <th scope="row">{{ $slot->Name }}</th>
                                    <td>{{ $slot->slot_number }}</td>
                                    <td>{{ $slot->used_slot }}</td>
                                    <td>{{ max(0, $slot->slot_number - $slot->used_slot) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="mt-4" aria-labelledby="available-slots">
            <h2 id="available-slots">Choose Your Slot</h2>
            @if($slotPlans->isEmpty())
                <p>Slot plans are currently unavailable.</p>
            @else
                <form action="{{ route('contact') }}" method="GET">
                    <div class="row">
                        @foreach($slotPlans as $plan)
                            @php($quantity = [3 => 5, 4 => 10, 5 => 15][$plan->id])
                            <div class="col-lg-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h3>{{ $quantity }} slots</h3>
                                        <p>€{{ $plan->Price }} · {{ $plan->duration }} days</p>
                                        <ul>
                                            <li>3X more ad views</li>
                                            <li>Listed below agent ads</li>
                                            <li>Extra large ad format</li>
                                        </ul>
                                        <label>
                                            <input type="radio" name="slot" value="{{ $plan->id }}" required>
                                            Select {{ $quantity }} slots
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-danger">Proceed to checkout</button>
                </form>
            @endif
        </section>
    </main>
@endsection
