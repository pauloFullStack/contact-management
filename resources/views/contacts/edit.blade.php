<div style="padding-right: 15px">
    <a href="{{ route('contacts.index') }}">Back</a>
</div>

<div>
    <form action="{{ route('contacts.update', $data) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ $data->name }}" required />
        </div>
        
        <div>
            <label>Email</label>
            <input type="text" name="email" value="{{ $data->email }}" required />
        </div>

        <div>
            <label>Phone</label>
            <input type="text" name="phone" value="{{ $data->contact }}" required />
        </div>

        <input type="hidden" name="id" value="{{ $data->id }}" />

        <button type="submit" >Save</button>
    </form>
</div>
