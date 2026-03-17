<table class="table table-responsive" id="courts-table">
    <thead>
        <tr>
            <th>Surface</th>
            <th>Floodlights</th>
            <th>Indoor</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
    @foreach($courts as $court)
        <tr>
            <td>{{ $court->surface }}</td>
            <td>{{ $court->floodlights ? 'Yes' : 'No' }}</td>
            <td>{{ $court->indoor ? 'Yes' : 'No' }}</td>
            <td>
                {!! Form::open(['route' => ['courts.destroy', $court->id], 'method' => 'delete']) !!}

                    <a href="{{ route('courts.show', $court->id) }}">View</a> |
                    <a href="{{ route('courts.edit', $court->id) }}">Edit</a> |
                    {!! Form::button('Delete', [
                        'type' => 'submit',
                        'onclick' => "return confirm('Are you sure?')"
                    ]) !!}

                {!! Form::close() !!}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>