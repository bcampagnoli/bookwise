create table usuarios (
    id integer primary key,
    nome varchar(255) not null,
    email varchar(255) not null unique,
    senha varchar(255) not null
);

create table livros (
    id integer primary key,
    titulo varchar(255) not null,
    autor varchar(255) not null,
    descricao text not null,
    ano_de_lancamento integer not null,
    imagem varchar(255),
    usuario_id integer not null,
    foreign key (usuario_id) references usuarios (id) on delete cascade
);

create table avaliacoes (
    id integer primary key,
    usuario_id integer not null,
    livro_id integer not null,
    avaliacao text not null,
    nota integer not null check (nota between 1 and 5),
    foreign key (usuario_id) references usuarios (id) on delete cascade,
    foreign key (livro_id) references livros (id) on delete cascade
);
