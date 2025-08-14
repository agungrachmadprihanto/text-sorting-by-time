<!DOCTYPE html>
<html>
<head>
    <title>Save Text to File</title>
</head>
<body>
   <h2>Save Text with DateTime Format: 2025-08-06T12:31:30.103+07:00</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form method="POST" action="/save-text">
        @csrf
        <label>Datetime:</label>
        <input type="text" name="datetime" placeholder="2025-08-06T12:31:30.103+07:00" required>
        <br><br>
        <label>Head:</label>
        <input type="text" name="text" placeholder="Type something..." required>
        <br><br>
        <br><br>
        <label>Body:</label>
        {{-- <input type="text" name="text" placeholder="Type something..." required>
         --}}
        {{-- <TEXTAREA Cols="30" Rows="5" name="text" required></TEXTAREA> --}}
        <br><br>
        <button type="submit">Save</button>
    </form>

    <h3>File Contents:</h3>
    <pre>
        {{ Storage::exists('data.txt') ? Storage::get('data.txt') : 'No data yet.' }}
    </pre>
</body>
</html>
