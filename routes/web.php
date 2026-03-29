<?php

declare(strict_types=1);

use App\Models\Address;
use App\Models\Book;
use App\Models\Post;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Aula 05.1
Route::get('has-one', function () {
    $user = User::query()
        // eager loading (carrega antes)
        ->with('address')
        ->find(1);
    dump($user);

    // lazy loading (carrega depois)
    //    dump($user->address);
    /*$user->address()->update([
        'street' => 'Rua teste 2',
        'number' => '122345',
    ]);*/
    echo '<pre>' . json_encode($user, JSON_PRETTY_PRINT) . '</pre>';

    $address = Address::query()
        ->with('user')
        ->find(4);
    dump($address);
});

// Aula 05.3
Route::get('has-many', function () {
    $user = User::query()
        ->with('books')
        ->find(1);
    /*foreach ($users as $user) {
        echo "<p>O Usuário {$user->name} escreveu os seguintes livros: </p>";
        if ($user->books->count() > 0) {
            foreach ($user->books as $book) {
                echo "<p>#{$book->id} {$book->title}</p>";
            }
        } else {
            echo '<p>Não Cadastrou Livros</p>';
        }
    }*/
    echo "<p>O Usuário {$user->name} escreveu os seguintes livros: </p>";
    if ($user->books->count() > 0) {
        foreach ($user->books as $book) {
            echo "<p>#{$book->id} {$book->title}</p>";
        }
    } else {
        echo '<p>Não Cadastrou Livros</p>';
    }
    //    $user->books()->create(['title' => 'Outro Livro']);

    $book = Book::query()
        ->with('user')
        ->find(1);
    dump($book);

    echo "<p>O Usuário {$book->user->name} Escreveu o Livro: {$book->title}</p>";
});

// Aula 05.4
Route::get('/has-one-of-many', function () {
    $user = User::query()
        ->with(['latestBook', 'oldestBook', 'specificBook'])
        ->find(1);
    dump($user);
});

// Aula 05.5
Route::get('/has-one-through', function () {
    echo '<p>Usuário tem 1 Editora Através de Livros</p>';
    $user = User::query()
        ->with(['publisher', 'publisherTest'])
        ->find(1);
    dump($user);
    echo '<p>Editora tem 1 Usuário Através de Livros</p>';
    $publisher = Publisher::query()
        ->with(['book.user'])
        ->find(1);
    dump($publisher);
});

// Aula 05.6
Route::get('many-to-many', function () {
    $post = Post::query()
        ->find(1);

    //    $post->categories()->attach([4]); // Adicionar
    //    $post->categories()->detach([4]); // Remover
    $post->categories()->sync([1, 2, 3]); // Atualizar
    //    $post->categories()->syncWithoutDetaching([2]); // Atualizar sem remover
    //    $post->categories()->toggle() // Faz a inversão, assim como o toggle de um botão

    echo '<p>Mostrando as Várias Categorias de um Post</p>';
    $posts = Post::query()
        ->with('categories')
        ->get();
    foreach ($posts as $post) {
        echo "# {$post->id} {$post->title}";
        foreach ($post->categories as $category) {
            dump($category->pivot);
            echo "<pre>Categoria: #{$category->id} {$category->title}</pre>";
        }
    }
    dump($posts);

    /*echo '<p>Mostrando os Vários Posts de uma Categoria</p>';
    $category = Category::query()
        ->with('posts')
        ->find(1);
    dump($category);*/

});

// Aula 05.7
Route::get('morph-to', function () {
    echo 'Relação de Post com Comentário.';
    $post = Post::query()
        ->with('comments')
        ->find(1);
    /*$post->comments()->create([
        'content' => 'Teste Comentário de Post',
    ]);*/
    $post->refresh();
    dump($post);

    echo "<p>#{$post->id} {$post->title}</p>";
    foreach ($post->comments as $comment) {
        echo "<pre>Comentário: #{$comment->id} {$comment->content}</pre>";
    }

    /*echo 'Relação de Usuário com Comentário.';
    $user = User::query()
        ->with('comments')
        ->find(1);*/
    /*$user->comments()->create([
        'content' => 'Comentário para Usuário.',
    ]);*/
    /*$user->refresh();
    dump($user);

    echo "#{$user->id} {$user->name}";
    foreach ($user->comments as $userComment) {
        $newComment = $comment;
        dump($newComment);
        echo "<pre>Comentário: #{$userComment->id} {$userComment->content}</pre>";
    }*/

    $user = User::query()
        ->with('comment')
        ->find(1);
    dump($user);
    echo "O Usuário: #{$user->id} Nome: {$user->name} tem o Comentário: {$user->comment->content}";
});
