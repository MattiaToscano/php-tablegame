Crea una tabella principale e la relativa migration, definendo i campi necessari per descrivere ogni gioco.

Ogni gioco dovrà avere:

Titolo

Autore/i del gioco

Editore

Anno di pubblicazione

Genere/Tipologia (es. cooperativo, party, strategia, filler, wargame…)

Codice univoco (es. SKU o EAN se vuoi simulare un barcode)

Numero di giocatori min–max

Durata media (minuti)

Età consigliata

Disponibilità (sì/no)

Stato del gioco (es. nuovo, buono, usurato, incompleto)

👉 Possono servirti colonne di servizio: note (testo breve), flag “in vetrina”, immagini (URL), e i classici timestamps.

Inserisci dati finti (10–15 giochi realisitici) tramite PhpMyAdmin.

Crea un modello e un controller.

Homepage: mostra tutti i giochi disponibili, ordinati alfabeticamente per titolo.

Bonus (facoltativi)

Evidenzia i giochi non disponibili (stile o badge).

Conteggio per genere: calcola e mostra quanti giochi appartengono a ciascun genere.

Aggiungi un campo “prestato a” (nome del giocatore) compilato solo se il gioco non è disponibile.

Mostra un badge età (es. “8+”) e un range giocatori (es. “2–4”) in scheda.

Campo “componenti mancanti” (testo breve) visibile solo se lo stato è “incompleto”.

Requisiti di visualizzazione (minimi)

Lista con titolo, editore, genere, range giocatori, durata.

Ordinamento alfabetico per titolo (A→Z).

Solo elementi disponibili in lista principale.
