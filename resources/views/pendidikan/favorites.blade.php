<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Favorit - TemuPendidikan</title>

</head>

<body>

    <h1>Sekolah Favorit</h1>

    @if($favorites->count() > 0)

        @foreach($favorites as $favorite)

            <div>

                <h2>
                    {{ $favorite->school->name }}
                </h2>

                <p>
                    {{ $favorite->school->address }}
                </p>

            </div>

            <hr>

        @endforeach

    @else

        <p>
            Belum ada sekolah yang kamu simpan.
        </p>

    @endif

</body>

</html>