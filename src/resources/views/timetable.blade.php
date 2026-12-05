<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POSSE大学 時間割</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-serif text-black">
    <main class="mx-auto my-1 max-w-[840px] rounded-xl border border-slate-200 bg-white p-3">
        <h1 class="mb-8 text-4xl font-bold sm:text-5xl">POSSE大学 時間割</h1>

        <section aria-labelledby="monday-heading">
            <h2 id="monday-heading" class="mb-7 text-3xl font-bold">
                区画1：月曜日の授業
            </h2>

            <div class="overflow-x-auto">
                <table class="border-separate border-spacing-[2px] border border-gray-500 text-xl [&_th]:border [&_th]:border-gray-500 [&_th]:p-1 [&_th]:text-center [&_td]:border [&_td]:border-gray-500 [&_td]:p-1">
                    <thead>
                        <tr>
                            <th scope="col">時限</th>
                            <th scope="col">授業名</th>
                            <th scope="col">担当教員</th>
                            <th scope="col">教室</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($monday as $course)
                            <tr>
                                <td>{{ $course->period }}</td>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->teacher }}</td>
                                <td>{{ $course->room }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mt-8" aria-labelledby="required-heading">
            <h2 id="required-heading" class="mb-7 text-3xl font-bold">
                区画2：必修科目
            </h2>

            <div class="overflow-x-auto">
                <table class="border-separate border-spacing-[2px] border border-gray-500 text-xl [&_th]:border [&_th]:border-gray-500 [&_th]:p-1 [&_th]:text-center [&_td]:border [&_td]:border-gray-500 [&_td]:p-1">
                    <thead>
                        <tr>
                            <th scope="col">授業名</th>
                            <th scope="col">単位数</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($required as $course)
                            <tr>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->credits }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>