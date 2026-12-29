<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management · Edit Student</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background: linear-gradient(145deg, #eef2f7 0%, #f9fcff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
        }

        .form-card {
            max-width: 1100px;
            width: 100%;
            background: #ffffff;
            border-radius: 2rem;
            box-shadow: 0 20px 40px -12px rgba(0, 20, 30, 0.25), 0 8px 24px -6px rgba(0, 32, 64, 0.1);
            padding: 2.5rem 2.8rem;
            transition: all 0.2s ease;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .form-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e9edf4;
            padding-bottom: 1.25rem;
        }

        .form-header i {
            font-size: 2rem;
            color: #1e4a6b;
            background: #e3f0fa;
            padding: 0.7rem;
            border-radius: 1.2rem;
            box-shadow: 0 6px 12px -6px rgba(30, 74, 107, 0.2);
        }

        .form-header h1 {
            font-size: 1.9rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #0b2a3e;
            margin-right: auto;
        }

        .form-header span {
            font-size: 0.9rem;
            font-weight: 400;
            color: #5b6f82;
            background: #f1f5f9;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            letter-spacing: 0.01em;
        }

        .student-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.8rem 2rem;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #3d4f62;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .form-group label i {
            font-size: 0.9rem;
            color: #2c6b9c;
            width: 1.2rem;
            text-align: center;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background: #f8fafd;
            border: 1.5px solid #dee5ed;
            border-radius: 1rem;
            transition: all 0.2s;
        }

        .input-wrapper:focus-within {
            border-color: #2c6b9c;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(44, 107, 156, 0.1);
        }

        .input-wrapper i {
            color: #7b8fa1;
            font-size: 1rem;
            padding: 0 0 0 1rem;
            min-width: 2.2rem;
            text-align: center;
        }

        .input-wrapper input,
        .input-wrapper select,
        .input-wrapper textarea {
            width: 100%;
            border: none;
            background: transparent;
            padding: 0.9rem 1rem 0.9rem 0.4rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: #1d2b3a;
            outline: none;
            border-radius: 1rem;
            font-family: inherit;
        }

        .input-wrapper select {
            cursor: pointer;
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%237b8fa1" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>');
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.2rem;
        }

        .input-wrapper textarea {
            resize: vertical;
            min-height: 85px;
            padding: 0.9rem 1rem 0.9rem 0.4rem;
        }

        .file-input-wrapper {
            background: #f8fafd;
            border: 1.5px dashed #b8ccdf;
            border-radius: 1rem;
            padding: 0.2rem;
            transition: all 0.2s;
        }

        .file-input-wrapper:hover {
            border-color: #2c6b9c;
            background: #f2f8ff;
        }

        .file-input-wrapper input[type="file"] {
            width: 100%;
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            color: #1d2b3a;
            cursor: pointer;
            border: none;
            background: transparent;
        }

        .file-input-wrapper input[type="file"]::file-selector-button {
            background: #e3eef9;
            border: none;
            border-radius: 0.8rem;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            color: #1e4a6b;
            cursor: pointer;
            transition: background 0.15s;
            margin-right: 1rem;
            font-family: inherit;
            border: 1px solid #cbdae9;
        }

        .file-input-wrapper input[type="file"]::file-selector-button:hover {
            background: #cdddec;
        }

        .gender-group {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            background: #f8fafd;
            border: 1.5px solid #dee5ed;
            border-radius: 1rem;
            padding: 0.5rem 1rem;
            height: 100%;
        }

        .gender-option {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: #1d2b3a;
            cursor: pointer;
        }

        .gender-option input[type="radio"] {
            accent-color: #2c6b9c;
            width: 1rem;
            height: 1rem;
            margin: 0;
            cursor: pointer;
        }

        .form-actions {
            grid-column: span 2;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 1.2rem;
            margin-top: 1.2rem;
            padding-top: 1.5rem;
            border-top: 2px solid #e9edf4;
        }

        .btn {
            border: none;
            padding: 0.85rem 2.2rem;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 2rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.2s ease;
            letter-spacing: 0.01em;
            font-family: inherit;
            text-decoration: none;
        }

        .btn-primary {
            background: #1e4a6b;
            color: white;
            box-shadow: 0 8px 18px -8px rgba(30, 74, 107, 0.4);
        }

        .btn-primary:hover {
            background: #143a54;
            transform: translateY(-2px);
            box-shadow: 0 12px 22px -10px rgba(30, 74, 107, 0.5);
        }

        .btn-secondary {
            background: #ffffff;
            color: #3a5569;
            border: 1.5px solid #d0dde9;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
        }

        .btn-secondary:hover {
            background: #f2f7fc;
            border-color: #b1c7db;
        }

        .field-hint {
            font-size: 0.75rem;
            color: #6c8196;
            margin-left: 0.3rem;
            margin-top: 0.1rem;
            display: flex;
            align-items: center;
            gap: 0.2rem;
        }

        @media (max-width: 850px) {
            .form-card {
                padding: 2rem 1.8rem;
            }

            .student-form {
                grid-template-columns: 1fr;
                gap: 1.2rem;
            }

            .full-width {
                grid-column: span 1;
            }

            .form-actions {
                grid-column: span 1;
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .btn {
                justify-content: center;
            }

            .form-header {
                flex-wrap: wrap;
            }

            .form-header h1 {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem 0.8rem;
            }

            .form-card {
                padding: 1.5rem 1.2rem;
            }

            .gender-group {
                flex-wrap: wrap;
                gap: 1rem;
            }
        }

        .text-danger {
            color: red;
            text-transform: capitalize
        }
    </style>
</head>

<body>

    <div class="form-card">
        <div class="form-header">
            <i class="fas fa-user-edit"></i>
            <h1>Edit student</h1>
            <span><i class="fas fa-pen-alt" style="font-size: 0.8rem; margin-right: 4px;"></i>all fields </span>
        </div>

        <img src="{{ $finddata->student_profile_image }}" width="80" height="80" alt="image not found"
            style="color: black;margin:10px 0px">
        <form action="{{ url('/student/update/'.$finddata->id) }}" method="POST" class="student-form">
            @csrf
            <div class="form-group">
                <input type="hidden" name="oldimg" value="{{ $finddata->student_profile_image }}">
                <label><i class="fas fa-user"></i> Student name</label>
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" name="studentname" value="{{ $finddata->student_name }}"
                        placeholder="e.g. Aptech Student ">
                </div>


                @error('studentname')
                    <span class="text-danger">field is required!</span>
                @enderror


            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email address</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="studentemail" value="{{ $finddata->student_email }}"
                        placeholder="aptechstudent@aptech.com">
                </div>

                @error('studentemail')
                    <span class="text-danger">field is required!</span>
                @enderror
            </div>

            <div class="form-group">
                <label><i class="fas fa-calendar-alt"></i> Date of birth</label>
                <div class="input-wrapper">
                    <i class="fas fa-calendar-alt"></i>
                    <input type="date" name="studentdob" value="{{ $finddata->student_dob }}">
                </div>

                @error('studentdob')
                    <span class="text-danger">field is required!</span>
                @enderror
            </div>

            <div class="form-group">
                <label><i class="fas fa-camera"></i> Profile image</label>
                <div class="input-wrapper file-input-wrapper">
                    <input type="file" name="studentimage">
                </div>
                <div class="field-hint"><i class="fas fa-info-circle"></i> JPG, PNG (max 5MB)</div>
                @error('studentimage')
                    <span class="text-danger">field is required!</span>
                @enderror
            </div>

            <div class="form-group">
                <label><i class="fas fa-book-open"></i> Course</label>
                <div class="input-wrapper">
                    <i class="fas fa-book-open"></i>
                    <select name="studentcourse">
                        <option disabled selected>Select a course</option>

                        @php

                            $course = [
                                'Computer Science',
                                'Business Administration',
                                'Mechanical Engineering',
                                'Fine Arts',
                                'Data Science',
                                'Psychology',
                            ];
                            $is_select = '';
                        @endphp

                        @foreach ($course as $item)
                            @php
                                if ($finddata->student_course === $item) {
                                    $is_select = 'selected';
                                } else {
                                    $is_select = '';
                                }
                            @endphp

                            <option {{ $is_select }} value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </select>

                </div>
                @error('studentcourse')
                    <span class="text-danger">field is required!</span>
                @enderror
            </div>

            <div class="form-group">
                <label><i class="fas fa-venus-mars"></i> Gender</label>
                <div class="gender-group">
                    @php
                        $is_gender = "";
                        $gender = ["Male","Female","Other"];

                    @endphp
                    @foreach ($gender as $genderitem )
                        @php
                            if($genderitem === $finddata->student_gender){
                                $is_gender="checked";
                            }
                            else{
                                $is_gender = "";
                            }
                        @endphp
                    <label class="gender-option">
                        <input type="radio"  {{$is_gender}} name="studentgender" value="{{$genderitem}}"> {{$genderitem}}
                    </label>
                    <label class="gender-option">
                        @endforeach
                   
                </div>
                @error('studentgender')
                    <span class="text-danger">field is required!</span>
                @enderror
            </div>

            <div class="form-group">
                <label><i class="fas fa-university"></i> Institute</label>
                <div class="input-wrapper">
                    <i class="fas fa-university"></i>
                    <input type="text" name="studentinstitute" value="{{ $finddata->student_institute }}"
                        placeholder="e.g. lincoln university">
                </div>
                @error('studentinstitute')
                    <span class="text-danger">field is required!</span>
                @enderror
            </div>

            <div class="form-group">
                <label><i class="fas fa-clock"></i> Course duration</label>
                <div class="input-wrapper">
                    <i class="fas fa-clock"></i>
                    <input type="text" name="studentcourseduration" value="{{ $finddata->course_duration }}"
                        placeholder="e.g. 4 years, 6 months">
                </div>
                @error('studentcourseduration')
                    <span class="text-danger">field is required!</span>
                @enderror
            </div>

            <div class="form-group full-width">
                <label><i class="fas fa-map-pin"></i> Address</label>
                <div class="input-wrapper">
                    <i class="fas fa-map-pin"></i>
                    <textarea placeholder="Street, city, postal code, country"  name="studentaddress">{{$finddata->student_address}}</textarea>
                </div>
                @error('studentaddress')
                    <span class="text-danger">field is required!</span>
                @enderror
            </div>

            <div class="form-actions">

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check-circle"></i> Update student
                </button>
            </div>
        </form>
    </div>
</body>

</html>
