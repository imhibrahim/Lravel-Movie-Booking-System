export default function MovieTicketPage(){return (<div className='min-h-screen bg-gradient-to-br from-slate-950 via-black to-red-950 text-white p-8'>
<div className='max-w-5xl mx-auto'>
<h1 className='text-5xl font-bold text-center mb-3'>🎬 {{$title}}</h1>
<p className='text-center text-slate-300 mb-10'>{{$date}}</p>
<div className='relative overflow-hidden rounded-[32px] shadow-2xl bg-white/10 backdrop-blur-xl border border-white/20 grid md:grid-cols-3'>

@foreach ($ticket as $ticket )
    


<div className='md:col-span-2 p-8'>
<p className='text-red-400 font-semibold tracking-[0.3em] mb-3'>{{$ticket->movie->title}}</p>
<h2 className='text-4xl font-bold mb-2'>{{$ticket->movie->description}}</h2>
<p className='text-slate-300 mb-8'>Language : {{$ticket->movie->language}}</p>
<div className='grid grid-cols-2 md:grid-cols-4 gap-4'>
<div className='bg-black/30 rounded-2xl p-4'><p className='text-xs text-slate-400'>Date :</p><p className='font-semibold'> {{$ticket->movie->release_date}}</p></div>
<div className='bg-black/30 rounded-2xl p-4'><p className='text-xs text-slate-400'>Duration :</p><p className='font-semibold'>{{$ticket->movie->duration}}</p></div>
<div className='bg-black/30 rounded-2xl p-4'><p className='text-xs text-slate-400'>Ticket</p><p className='font-semibold'>{{ $ticket->ticket}}</p></div>
<div className='bg-black/30 rounded-2xl p-4'><p className='text-xs text-slate-400'>Theater : </p><p className='font-semibold'>{{$ticket->theater->name}}</p></div>
</div>
<div className='mt-8 h-24 rounded-2xl bg-gradient-to-r from-white/10 to-transparent flex items-center justify-center text-slate-300'>|||| |||| |||| | ||||</div>
</div>


<div className='border-l border-dashed border-white/20 p-8 flex flex-col justify-between bg-black/20'>
<div>
<p className='text-slate-400 text-sm'>Location : {{$ticket->theater->location}}</p>
<p className='text-2xl font-bold mb-6'>#MV2026</p>
<p className='text-slate-400 text-sm'>Price : {{$ticket->ticket*1000}} Pkr</p>

</div>
<div className='mt-8 rounded-2xl bg-white text-black p-4 text-center font-semibold'>Scan QR Entry</div>
</div>


@endforeach



</div>
</div>
</div>)}
