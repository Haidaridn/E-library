@extends('layouts.app')

@section('content')

<div class="container mx-auto px-6 py-8">

<h1 class="text-3xl font-bold text-gray-800 mb-8">
Library Dashboard
</h1>

<!-- STAT CARDS -->
<div class="grid md:grid-cols-3 gap-6 mb-10">

<div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white p-6 rounded-2xl shadow-lg">
<p class="text-sm opacity-80">Total Books</p>
<h2 class="text-3xl font-bold mt-2">{{ $books }}</h2>
</div>

<div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white p-6 rounded-2xl shadow-lg">
<p class="text-sm opacity-80">Total Authors</p>
<h2 class="text-3xl font-bold mt-2">{{ $authors }}</h2>
</div>

<div class="bg-gradient-to-r from-amber-500 to-amber-600 text-white p-6 rounded-2xl shadow-lg">
<p class="text-sm opacity-80">Total Genres</p>
<h2 class="text-3xl font-bold mt-2">{{ $genres }}</h2>
</div>

</div>


<!-- CHART -->
<div class="bg-white rounded-2xl shadow-lg p-8">

<h2 class="text-xl font-semibold mb-6 text-gray-700">
Library Statistics
</h2>

<canvas id="libraryChart" height="100"></canvas>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const books = {{ $books }};
const authors = {{ $authors }};
const genres = {{ $genres }};

const ctx = document.getElementById('libraryChart').getContext('2d');

new Chart(ctx,{
type:'bar',
data:{
labels:['Books','Authors','Genres'],
datasets:[{
label:'Total Data',
data:[books,authors,genres],
backgroundColor:[
'#6366f1',
'#10b981',
'#f59e0b'
],
borderRadius:8
}]
},
options:{
plugins:{
legend:{display:false}
},
scales:{
y:{
beginAtZero:true
}
}
}
});

</script>

@endsection