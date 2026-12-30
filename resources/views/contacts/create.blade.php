<div style="padding-right: 15px">
    <a href="{{ route('contacts.index') }}">Back</a>
</div>

<div>
    <form action="{{ route('contacts.store') }}" method="POST">
        @csrf
        @method('POST')

        <div>
            <label>Name</label>
            <input type="text" name="name" required />
        </div>

        <div>
            <label>Email</label>
            <input type="text" name="email" required />
        </div>

        <div>
            <label>Phone</label>
            <input type="text" name="contact" required />
        </div>

        <button type="submit">Save</button>
    </form>
</div>
