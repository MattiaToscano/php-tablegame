
@extends('layouts.master')

@section('content')
	<div style="min-height: 60vh; padding: 2rem;">
		<div style="text-align: center; margin-bottom: 3rem;">
			<h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Benvenuto su TableGame!</h1>
			<p style="font-size: 1.2rem; color: #444; max-width: 600px; margin: 0 auto;">Scopri, gioca e condividi i migliori giochi da tavolo online. Inizia subito una nuova partita o consulta le regole!</p>
		</div>

		<!-- Tabella Giochi da Tavolo -->
		<div style="max-width: 1200px; margin: 0 auto;">
			<h2 style="font-size: 2rem; margin-bottom: 1.5rem; text-align: center;">I Nostri Giochi</h2>
			
			<table style="width: 100%; border-collapse: collapse; margin-bottom: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
				<thead>
					<tr style="background-color: #f8f9fa;">
						<th style="padding: 1rem; text-align: left; border: 1px solid #ddd; font-weight: bold;">Nome Gioco</th>
						<th style="padding: 1rem; text-align: left; border: 1px solid #ddd; font-weight: bold;">Descrizione</th>
						<th style="padding: 1rem; text-align: center; border: 1px solid #ddd; font-weight: bold;">Giocatori</th>
						<th style="padding: 1rem; text-align: center; border: 1px solid #ddd; font-weight: bold;">Durata (min)</th>
						<th style="padding: 1rem; text-align: center; border: 1px solid #ddd; font-weight: bold;">Azione</th>
					</tr>
				</thead>
				<tbody>
					{{-- I giochi verranno caricati dal database --}}
					@forelse($games ?? [] as $game)
						<tr style="background-color: {{ $loop->even ? '#f8f9fa' : '#fff' }};">
							<td style="padding: 1rem; border: 1px solid #ddd; font-weight: 500;">{{ $game->name }}</td>
							<td style="padding: 1rem; border: 1px solid #ddd;">{{ $game->description }}</td>
							<td style="padding: 1rem; border: 1px solid #ddd; text-align: center;">
								{{ $game->min_players }}{{ $game->max_players ? '-' . $game->max_players : '' }}
							</td>
							<td style="padding: 1rem; border: 1px solid #ddd; text-align: center;">{{ $game->average_duration }}</td>
							<td style="padding: 1rem; border: 1px solid #ddd; text-align: center;">
								<button style="background: #007bff; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;">Gioca</button>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="5" style="padding: 2rem; text-align: center; border: 1px solid #ddd; color: #666;">
								Nessun gioco disponibile al momento
							</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
