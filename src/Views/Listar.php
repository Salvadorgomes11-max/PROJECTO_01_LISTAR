<main>

    <h1>
        Listar Tarefas
    </h1>

    <table border 1px solid black>
        <tr>

            <th>ID</th>
            <th>Nome</th>
            <th>Descricao</th>
            <th>Estatuto</th>
            
            
            
        </tr>
        
        <?php foreach($tarefas as $taref): // recebi os dados do controller ?>

            <tr>
            
                <td><?= $taref["id"] ?></td>
                <td><?= $taref["nome"] ?></td>
                <td><?= $taref["descricao"] ?></td>
                <td><?= $taref["statuto"] ?></td>

                <td>
                    <a href="/PROJECTO_01_LISTAR/actualisar/<?= $taref['id'] ?>">Opdate</a>
                </td>

                <td>
                    <a href="/PROJECTO_01_LISTAR/eliminar/<?= $taref['id'] ?>">Delete</a>
                </td>

            </tr>

        <?php endforeach; ?>

    </table><br>


    <?php if ($umaTarefa !== null): ?>

        <form action="/PROJECTO_01_LISTAR/actualisar/<?= $taref['id'] ?>" method = "POST">

            <label for="">Nome</label><br>
            <input type="text"
                    value = "<?= $umaTarefa["nome"]?>"
                    name="name"
                    id="name"><br>

            <label for="">Descricao</label><br>
            <input type="text" value = "<?= $umaTarefa["descricao"]?>" name="descricao" id="descricao"><br>

            <label for="">Estatuto</label><br>
            <select name="Statuto"  id="Statuto"><br>

                    <option value="Por Fazer" <?= $umaTarefa['statuto'] == 1 ? 'selected' : '' ?>>Por fazer</option>
                    <option value="Em Andamento" <?= $umaTarefa['statuto'] == 2 ? 'selected' : '' ?>>Em andamento</option>
                    <option value="Feito" <?= $umaTarefa['statuto'] == 3 ? 'selected' : '' ?>>Feito</option>


            </select><br><br>

            <button type="submit">Actualisar</button>
            
        </form>
    <?php endif; ?>

</main>