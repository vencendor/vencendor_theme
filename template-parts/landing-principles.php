<?php
$principles = array(
	array(
		vencendor_landing_text( 'Architettura e scelte tecniche', 'Architecture and technical decisions' ),
		vencendor_landing_text(
			'Parto dagli obiettivi del progetto, dai suoi vincoli e da come il sistema potrebbe evolvere. Confronto le soluzioni possibili tenendo conto di prestazioni, costi e semplicità di manutenzione. Scelgo l’architettura che risponde meglio a queste esigenze e che permette di aggiungere nuove funzionalità con interventi mirati.',
			'I start with the project goals, its constraints, and how the system might evolve. I compare options based on performance, cost, and ease of maintenance. I choose the architecture that best meets those needs and lets us add features through focused changes.'
		),
	),
	array(
		vencendor_landing_text( 'Comunicazione', 'Communication' ),
		vencendor_landing_text(
			'All’inizio chiarisco gli obiettivi, le priorità e i criteri per capire quando una funzionalità è pronta. Durante lo sviluppo condivido i progressi e segnalo per tempo i vincoli che possono cambiare il piano. Quando ci sono più opzioni, spiego cosa comporta ciascuna.',
			'At the start I clarify the goals, priorities, and criteria for deciding when a feature is ready. During development I share progress and flag constraints early if they could change the plan. When there are several options, I explain what each one involves.'
		),
	),
	array(
		vencendor_landing_text( 'Documentazione', 'Documentation' ),
		vencendor_landing_text(
			'Documento come avviare il progetto, configurare gli ambienti e usare le API. Registro anche le decisioni tecniche che sarebbe difficile ricostruire leggendo il codice. Aggiorno queste informazioni insieme al software, così chi prende in mano il progetto può orientarsi e lavorare in autonomia.',
			'I document how to run the project, configure environments, and use the APIs. I also record technical decisions that would be hard to reconstruct from the code. I keep this documentation up to date with the software so whoever takes over can find their way around and work independently.'
		),
	),
	array(
		vencendor_landing_text( 'Test', 'Testing' ),
		vencendor_landing_text(
			'Do priorità ai flussi in cui un errore avrebbe più conseguenze, come l’accesso, il salvataggio dei dati e lo scambio di informazioni con altri servizi. Verifico anche come il sistema gestisce gli errori e i casi limite. Automatizzo i controlli ricorrenti per ridurre il rischio di regressioni.',
			'I prioritize workflows where errors would have the biggest impact, such as signing in, saving data, and exchanging information with other services. I also check how the system handles failures and edge cases. I automate recurring checks to reduce the risk of regressions.'
		),
	),
	array(
		vencendor_landing_text( 'Stabilità', 'Stability' ),
		vencendor_landing_text(
			'Scelgo le tecnologie tenendo conto di come il software verrà distribuito, aggiornato e monitorato. Presto attenzione alle prestazioni e a cosa succede quando un servizio esterno risponde lentamente o si interrompe. Prima di un rilascio importante, valuto come ripristinare il servizio in caso di problemi.',
			'I choose technologies with deployment, updates, and monitoring in mind. I pay attention to performance and to what happens when an external service is slow or goes down. Before a major release, I plan how to restore service if something goes wrong.'
		),
	),
	array(
		vencendor_landing_text( 'Ottimizzazione', 'Optimization' ),
		vencendor_landing_text(
			'Misuro dove si perdono tempo e risorse, sia nel software sia nei flussi di lavoro. Riduco le elaborazioni superflue, intervengo sulle operazioni più lente e automatizzo i passaggi ripetitivi quando conviene. Verifico poi quanto è migliorato il sistema e quanto tempo si risparmia nel lavoro quotidiano.',
			'I measure where time and resources are lost in both the software and the workflows around it. I remove unnecessary processing, improve the slowest operations, and automate repetitive steps when it makes sense. I then measure how much the system has improved and how much time it saves in everyday work.'
		),
	),
);
?>
<section id="benefits" class="vencendor-principles vencendor-wave-start" aria-labelledby="vencendor-principles-title">
	<h2 id="vencendor-principles-title" class="vencendor-section-heading"><?php echo esc_html( vencendor_landing_text( 'Principi di lavoro', 'How I work' ) ); ?></h2>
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
