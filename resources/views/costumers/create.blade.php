<x-layout>
    <form action="{{ route('costumers.store') }}" method="POST">
        @csrf

        <h2>Create a new Costumer</h2>

        <label for="name" >Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >
        <br/>
        <label for="city" >City</label>
        <input
            type="text"
            id="city"
            name="city"
            value="{{ old('city') }}"
            required
        >
        <br/>

        <label for="telephone" >Phone Number</label>
        <input
            type="text"
            id="telephone"
            name="telephone"
            value="{{ old('telephone') }}"
            required
        >

        <br/>
        <label for="birthday">Date of Birth</label>
        <input class="date form-control" 
            type="text"
            id="birthday"
            name="birthday"
            value="{{ old('birthday') }}"
            required>

        <script type="text/javascript">

            $('.date').datepicker({  

            format: 'dd.mm.yyyy'

            }); 


        </script> 

        <br/>
        <button type="submit" class="btn">Create Costumer</button>

        <!-- validation errors -->
        @if ($errors->any())
        <ul class="px-4 py-2 bg-red-100">
            @foreach ($errors->all() as $error)
            <li class="my-2 text-red-500">{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    </form>
</x-layout>