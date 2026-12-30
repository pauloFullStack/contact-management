<div style="padding-top: 15px;padding-bottom: 25px">
    <a style="color: green" href="{{ route('contacts.create') }}" >Add contact</a>
</div>

<table style="align-content: left">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Edit</th>
            <th>Details</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $contact)
            <tr>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->contact }}</td>
                <td><a href="{{ route('contacts.edit', ['contact' => $contact]) }}" >Link</a></td>
                <td><a href="{{ route('contacts.show', ['contact' => $contact]) }}" >Link</a></td>
                <td>
                    <form action="{{ route('contacts.destroy', ['contact' => $contact]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan='5'>No contacts</td>
            </tr>
        @endforelse
    </tbody>
</table>
