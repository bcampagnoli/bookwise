<div class="p-2 rounded border-stone-800 border-2 bg-stone-900">

    <div class="flex gap-2">

        <div class="w-1/3">

            <?php if ($livro->imagem): ?>

                <img src="/<?= e($livro->imagem) ?>" alt="Capa de <?= e($livro->titulo) ?>" class="w-60 rounded">

            <?php else: ?>

                <div class="w-full max-w-40 aspect-2/3 rounded bg-stone-800 flex items-center justify-center text-4xl">📖</div>

            <?php endif; ?>

        </div>

        <div class=" flex flex-col gap-1">

            <a href="/livro?id=<?= e($livro->id) ?>" class="font-semibold hover:underline"><?= e($livro->titulo) ?></a>
            <div class="text-xs italic"><?= e($livro->autor) ?>, <?= e($livro->ano_de_lancamento) ?></div>
            <div class="text-xs italic"><?= str_repeat('⭐', (int) $livro->nota_avaliacao) ?>&nbsp;(<?= $livro->count_avaliacoes ?> <?= $livro->count_avaliacoes == 1 ? 'Avaliação' : 'Avaliações' ?>)</div>

        </div>

    </div>

    <div class="text-sm mt-2"><?= nl2br(e($livro->descricao)) ?></div>

</div>
