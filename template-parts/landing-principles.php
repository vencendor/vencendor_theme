<?php
$principles = array(
	array(
		'Architettura e scelte tecniche',
		'Parto dagli obiettivi del progetto, dai suoi vincoli e da come il sistema potrebbe evolvere. Confronto le soluzioni possibili tenendo conto di prestazioni, costi e semplicità di manutenzione. Scelgo l’architettura che risponde meglio a queste esigenze e che permette di aggiungere nuove funzionalità con interventi mirati.',
	),
	array(
		'Comunicazione',
		'All’inizio chiarisco gli obiettivi, le priorità e i criteri per capire quando una funzionalità è pronta. Durante lo sviluppo condivido i progressi e segnalo per tempo i vincoli che possono cambiare il piano. Quando ci sono più opzioni, spiego cosa comporta ciascuna.',
	),
	array(
		'Documentazione',
		'Documento come avviare il progetto, configurare gli ambienti e usare le API. Registro anche le decisioni tecniche che sarebbe difficile ricostruire leggendo il codice. Aggiorno queste informazioni insieme al software, così chi prende in mano il progetto può orientarsi e lavorare in autonomia.',
	),
	array(
		'Test',
		'Do priorità ai flussi in cui un errore avrebbe più conseguenze, come l’accesso, il salvataggio dei dati e lo scambio di informazioni con altri servizi. Verifico anche come il sistema gestisce gli errori e i casi limite. Automatizzo i controlli ricorrenti per ridurre il rischio di regressioni.',
	),
	array(
		'Stabilità',
		'Scelgo le tecnologie tenendo conto di come il software verrà distribuito, aggiornato e monitorato. Presto attenzione alle prestazioni e a cosa succede quando un servizio esterno risponde lentamente o si interrompe. Prima di un rilascio importante, valuto come ripristinare il servizio in caso di problemi.',
	),
	array(
		'Ottimizzazione',
		'Misuro dove si perdono tempo e risorse, sia nel software sia nei flussi di lavoro. Riduco le elaborazioni superflue, intervengo sulle operazioni più lente e automatizzo i passaggi ripetitivi quando conviene. Verifico poi quanto è migliorato il sistema e quanto tempo si risparmia nel lavoro quotidiano.',
	),
);
?>
<section id="benefits" class="vencendor-principles vencendor-wave-start" aria-labelledby="vencendor-principles-title">
	<h2 id="vencendor-principles-title" class="vencendor-section-heading">Principi di lavoro</h2>
	<ol class="vencendor-principles__grid" role="list">
		<?php foreach ( $principles as $index => list( $title, $description ) ) : ?>
			<li class="vencendor-card">
				<span class="vencendor-principles__number" aria-hidden="true"><?php printf( '%02d', $index + 1 ); ?></span>
				<h3><?php echo esc_html( $title ); ?></h3>
				<p><?php echo esc_html( $description ); ?></p>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
