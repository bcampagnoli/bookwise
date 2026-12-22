<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Wise</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-stone-950 text-stone-200">
    
    <header class="bg-stone-900">

        <nav class="mx-auto max-w-screen-lg flex justify-between py-4">

            <div class="font-bold text-xl tracking-wide">Book Wise</div>

            <ul class="flex space-x-4 font-bold">

                <li><a href="/" class="text-lime-500">Explorar</a></li>

                <?php if (auth()): ?>

                    <li><a href="/meus-livros" class="hover:underline">Meus Livros</a></li>

                <?php endif; ?>

            </ul>

            <ul>

                <?php if (auth()): ?>

                    <li class="flex space-x-4">

                        <span>Oi, <?= e(auth()->nome) ?></span>

                        <form method="POST" action="/logout">

                            <?= csrf_field() ?>

                            <button type="submit" class="hover:underline cursor-pointer">Sair</button>

                        </form>

                    </li>

                <?php else: ?>

                    <li><a href="/login">Fazer Login</a></li>

                <?php endif; ?>

            </ul>

        </nav>

    </header>

    <main class="mx-auto max-w-screen-lg space-y-6">

        <?php if ($mensagem = flash()->get('mensagem')): ?>

            <div class="border-green-800 bg-green-900 text-green-400 px-4 py-1 rounded-md border-2 text-sm font-bold">

                <?= e($mensagem) ?>

            </div>

        <?php endif; ?>

        <?php require base_path("views/{$view}.view.php"); ?>

    </main>

</body>
</html>
