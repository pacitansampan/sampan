@extends('layouts.app')
@section('content')
    <div class="container py-4">
        <div class="header text-center py-4">
            <h1 class="fw-bold">INSAN MUSIC PACITAN</h1>
        </div>

        {{-- Kalender gabungan --}}
        <div class="content-box">
            <div class="row g-3 mb-4 m-2">
                <div class="col-12">
                    <div class="card shadow-sm border-2 rounded-4 p-4">
                        <div class="d-flex justify-content-between">
                            <h3 class="fw-semibold text-center mt-3">Kalender Agenda</h3>
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                ➕ Tambah Agenda
                            </button>
                        </div>

                        <hr>
                        <div class="scroll-calendar">
                            <div id="calendar"></div>
                        </div>
                    </div>

                    <!-- Modal Tambah Agenda -->
                    <div class="modal fade modal-lg" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true" data-bs-backdrop="false">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('schedule.store') }}" method="post" class="mt-3">
                                        @csrf
                                        <div class="row g-2">
                                            <div class="col-md-5">
                                                <input type="text" class="form-control" id="title"
                                                    name="program_name" required placeholder="Enter program name">
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" id="date" name="broadcast_date"
                                                    class="form-control" required placeholder="Pilih Tanggal">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary w-100">Create</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @include('layouts.navbar')
@endsection

@push('styles')
    {{-- FullCalendar CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.19/main.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.19/main.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>
        .scroll-calendar {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .scroll-calendar>div {
            min-width: 800px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ==============================
            // 1. FullCalendar Gabungan
            // ==============================
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                timeZone: 'Asia/Jakarta',
                locale: 'id',
                initialView: window.innerWidth < 768 ? 'listMonth' : 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: window.innerWidth < 768 ? '' : 'dayGridMonth,timeGridWeek,listMonth'
                },
                buttonText: {
                    today: 'Hari ini',
                    month: 'Bulan',
                    week: 'Minggu',
                    day: 'Hari',
                    list: 'Daftar'
                },
                navLinks: true,
                editable: false,
                selectable: true,
                editable: false,
                eventStartEditable: false,
                eventDurationEditable: false,
                eventResizableFromStart: false,
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    meridiem: false
                },
                events: @json($events),
                eventContent: function(arg) {
                    let containerEl = document.createElement('div');
                    let html = `<span>${arg.event.title}</span>`;

                    // hanya schedule yg bisa dihapus
                    if (arg.event.id.startsWith("schedule-")) {
                        html += `
                                <button class="btn btn-sm btn-danger btn-delete" 
                                        data-id="${arg.event.id}" 
                                        style="float:right; padding:0 5px;">x</button>
                            `;
                    }

                    containerEl.innerHTML = html;
                    return {
                        domNodes: [containerEl]
                    };
                },
                eventDidMount: function(info) {
                    if (info.event.id.startsWith("agenda-")) {
                        info.el.style.backgroundColor = "#28a745";
                        info.el.style.borderColor = "#28a745";
                        info.el.style.color = "#fff";
                    }
                },
                windowResize: function() {
                    if (window.innerWidth < 768) {
                        calendar.changeView('listMonth');
                        calendar.setOption('headerToolbar', {
                            left: 'prev,next',
                            center: 'title',
                            right: ''
                        });
                    } else {
                        calendar.changeView('dayGridMonth');
                        calendar.setOption('headerToolbar', {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,listMonth'
                        });
                    }
                }
            });
            calendar.render();

            // ==============================
            // 2. Delete event jadwal
            // ==============================
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('btn-delete')) {
                    let eventId = e.target.getAttribute('data-id');
                    let cleanId = eventId.replace("schedule-", ""); // hapus prefix

                    if (confirm("Apakah Anda yakin ingin menghapus jadwal ini?")) {
                        $.ajax({
                            url: '/profile/schedule/' + cleanId,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function() {
                                let event = calendar.getEventById(eventId);
                                if (event) event.remove();
                                alert('Jadwal berhasil dihapus');
                            },
                            error: function() {
                                alert('Gagal menghapus jadwal');
                            }
                        });
                    }
                }
            });


            // ==============================
            // 3. Datepicker untuk tambah jadwal
            // ==============================
            const disabledDates = @json($disabledDates);
            const today = new Date();

            $("#date").datepicker({
                dateFormat: 'yy-mm-dd',
                beforeShowDay: function(date) {
                    const d = $.datepicker.formatDate('yy-mm-dd', date);

                    // Disable tanggal yang sudah ada
                    if (disabledDates.indexOf(d) !== -1) {
                        return [false, '', 'Tanggal sudah digunakan'];
                    }

                    // Disable tanggal sebelum hari ini
                    if (date < today) {
                        return [false, '', 'Tidak boleh memilih tanggal lalu'];
                    }

                    return [true, '', ''];
                }
            });
        });
    </script>
@endpush
