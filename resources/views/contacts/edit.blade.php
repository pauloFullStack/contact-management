<div>
    <form>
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

        <button>Save</button>
    </form>
</div>
