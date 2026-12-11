@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-lg border-0 rounded-4">

        <div class="card-header bg-success text-white rounded-top-4">

            <h4 class="mb-0">
                <i class="bi bi-person-workspace"></i>
                Teacher Course Assignment
            </h4>

        </div>


        <div class="card-body p-4">


            {{-- Success Message --}}
            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif



            <form method="POST"
                  action="{{ route('teacher.assignment.store') }}">

                @csrf



                {{-- Teacher Select --}}

                <div class="mb-4">

                    <label class="form-label fw-bold">

                        Select Teacher

                    </label>


                    <select name="teacher_id"
                            class="form-select"
                            required>


                        <option value="">

                            -- Select Teacher --

                        </option>


                        @foreach($teachers as $teacher)

                            <option value="{{ $teacher->id }}">

                                {{ $teacher->name }}

                            </option>

                        @endforeach


                    </select>


                </div>





                {{-- Courses --}}

                <div class="mb-4">


                    <label class="form-label fw-bold">

                        Assign Courses

                    </label>



                    <div class="row">


                        @foreach($courses as $course)


                            <div class="col-md-4 mb-3">


                                <div class="form-check card p-3 shadow-sm">


                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="courses[]"
                                           value="{{ $course->id }}"
                                           id="course{{ $course->id }}">


                                    <label class="form-check-label"
                                           for="course{{ $course->id }}">


                                        <strong>
                                            {{ $course->course_code }}
                                        </strong>

                                        <br>

                                        {{ $course->course_name }}

                                        <br>

                                        Credit:
                                        {{ $course->credit_hours }}


                                    </label>


                                </div>


                            </div>


                        @endforeach


                    </div>


                </div>

                <a href="{{ url()->previous() }}"
   class="btn btn-secondary px-4">

    <i class="bi bi-arrow-left"></i>

    Back

</a>
                <button type="submit"
                        class="btn btn-success px-4">


                    <i class="bi bi-save"></i>

                    Assign Courses


                </button>


            </form>


        </div>

    </div>

</div>


@endsection