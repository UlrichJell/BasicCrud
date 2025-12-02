<x-layout>
    <h2>Our Costumers</h2>

    <ul>
        @foreach($costumers as $costumer)
        <li>
            <div>
                <h3>{{ $costumer->name }}</h3>
                <p>from {{ $costumer->city }}</p>
                <p>can be reached via {{ $costumer->telephone }}</p>
                <p>and is born on {{ $costumer->birthday }}.</p>
            </div>

            <form action="{{  route('costumers.destroy', $costumer->id) }}" method="POST">
                @csrf
                @method('DELETE')
                
                <button type="submit" class="btn">Delete Costumer</button>
            </form>
        </li>
        @endforeach
    </ul>

    {{ $costumers->links() }}
</x-layout>