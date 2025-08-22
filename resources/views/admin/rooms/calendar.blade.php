@extends('admin.layouts.master')

@section('title', 'Blocked Dates for ' . $room->title)

@section('content')
<div class="container">
    <h2 class="mb-4">Blocked Dates - {{ $room->title }}</h2>

    <div id="calendar"></div>
</div>

<!-- FullCalendar CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roomId = {{ $room->id }};
        const blockedDates = @json($blockedDates);

        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            selectable: true,
            height: 'auto',
            events: blockedDates.map(date => ({
                title: 'Blocked',
                start: date,
                backgroundColor: 'red',
                borderColor: 'red',
                allDay: true
            })),
            select: function (info) {
                const date = info.startStr;

                if (confirm(`Block date: ${date}?`)) {
                    fetch("{{ route('admin.blocked-dates.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ room_id: roomId, date })
                    }).then(() => location.reload());
                }
            },
            eventClick: function (info) {
                const date = info.event.startStr;

                if (confirm(`Unblock date: ${date}?`)) {
                    fetch("{{ route('admin.blocked-dates.destroy') }}", {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ room_id: roomId, date })
                    }).then(() => location.reload());
                }
            }
        });

        calendar.render();
    });
</script>
@endsection
