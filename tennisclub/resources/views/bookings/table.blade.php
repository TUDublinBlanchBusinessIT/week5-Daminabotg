<div class="table-responsive">
    <table class="table table-responsive" id="bookings-table">
        <thead>
            <tr>
                <th>Booking Date</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Member</th>
                <th>Court</th>
                <th>Fee</th>
                <th colspan="3">Action</th>
            </tr>
        </thead>

        <tbody>
        @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->bookingdate }}</td>
                <td>{{ $booking->starttime }}</td>
                <td>{{ $booking->endtime }}</td>

                <td>
                    {{ optional($booking->memberid)->firstname }}
                    {{ optional($booking->memberid)->surname }}
                </td>

                <td>
                    {{ optional($booking->courtid)->surface }}
                </td>

                <td>{{ $booking->fee }}</td>

                <td>
                    {!! Form::open(['route' => ['bookings.destroy', $booking->id], 'method' => 'delete']) !!}
                        <div class="btn-group">
                            <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-default btn-xs">View</a>
                            <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-default btn-xs">Edit</a>

                            {!! Form::button('Delete', [
                                'type' => 'submit',
                                'class' => 'btn btn-danger btn-xs',
                                'onclick' => "return confirm('Are you sure?')"
                            ]) !!}
                        </div>
                    {!! Form::close() !!}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>