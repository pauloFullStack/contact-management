<div style="display: flex; justify-content: between;align-content: space-between">
    <div style="padding-right: 15px">
        <a href="{{ route('contacts.index') }}">Back</a>
    </div>
    <div style="padding-right: 15px">
        <a style="color: green" href="{{ route('contacts.create') }}">Add contact</a>
    </div>
    <div style="padding-right: 15px">
        <a href="{{ route('contacts.edit', ['contact' => $data]) }}">Edit</a>
    </div>
    <div>
        <form action="{{ route('contacts.destroy', ['contact' => $data]) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </div>
</div>


<div>
    <h1>Contact Details</h1>
    <p>Id: {{ $data->id }}</p>
    <p>Name: {{ $data->name }}</p>
    <p>Contact: {{ $data->contact }}</p>
    <p>Email: {{ $data->email }}</p>

</div>
