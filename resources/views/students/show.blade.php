<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>{{ $student->name }}</h2>
    <p>Class: {{ $student->class }}</p>

    <h3>Saldo: Rp {{ number_format($student->balance) }}</h3>

    <hr>

    <h4>Add Transaction</h4>
    <form method="POST" action="/transactions">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student->id }}">
        <select name="type">
            <option value="deposit">Deposit</option>
            <option value="withdraw">Withdraw</option>
        </select>
        <input name="amount" placeholder="Amount">
        <button>Save</button>

    </form>

    <hr>

    <h4>Transaction History</h4>
    <ul>
        @foreach ($transaction as $t)
            <li>
                {{ $t->date }} | {{ $t->type }} | Rp {{ number_format($t->amount) }}
            </li>

        @endforeach
    </ul>

    <a href="/"><- Back</a>


</body>
</html>
