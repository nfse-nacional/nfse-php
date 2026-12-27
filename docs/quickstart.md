---
title: Quickstart
sidebar_position: 2
---

## 🚀 Começando Rápido

### Instalação

```bash
composer require nfse-nacional/nfse-php
```

### Configuração Básica

Tudo começa com o `NfseContext`, onde você define o ambiente (Produção/Homologação) e o certificado digital.

```php
use Nfse\Nfse;
use Nfse\Http\NfseContext;
use Nfse\Enums\TipoAmbiente;

// 1. Configure o contexto
$context = new NfseContext(
    ambiente: TipoAmbiente::Homologacao,
    certificatePath: '/path/to/certificate.pfx',
    certificatePassword: 'minha-senha'
);

// 2. Instancie a façade principal
$nfse = new Nfse($context);
```

### Escolha seu Serviço

A biblioteca divide as funcionalidades em dois serviços principais:

#### Para Empresas (Prestadores)

Use o `ContribuinteService` para emitir notas, consultar DPS, e baixar documentos fiscais.

```php
$contribuinte = $nfse->contribuinte();

// Exemplo: Emitir uma nota
$resultado = $contribuinte->emitir($dps);
```

#### Para Prefeituras (Municípios)

Use o `MunicipioService` para baixar a arrecadação, consultar contribuintes no cadastro nacional e gerenciar parâmetros.

```php
$municipio = $nfse->municipio();

// Exemplo: Baixar notas emitidas contra o município
$notas = $municipio->baixarDfe(nsu: 100);
```

### Exemplo Rápido: Emitindo uma Nota (DPS)

```php
use Nfse\Dto\Nfse\DpsData;
use Nfse\Support\IdGenerator;

// 1. Gere o ID único
// Os mesmos CNPJ, município, série e número informados na DPS abaixo
$id = IdGenerator::generateDpsId('11222333000181', '3550308', '1', '1001');

// 2. Crie o objeto DPS. Sem o atributo versao, a biblioteca grava a versão padrão do schema.
$dps = new DpsData([
    'infDPS' => [
        '@attributes' => ['Id' => $id],
        'tpAmb' => 2,
        'dhEmi' => date('Y-m-d\TH:i:sP'),
        'verAplic' => 'App 1.0',
        'serie' => '1',
        'nDPS' => '1001',
        'dCompet' => date('Y-m-d'),
        'tpEmit' => 1,
        'finNFSe' => '0', // 0-NFS-e regular
        'cLocEmi' => '3550308', // São Paulo
        'prest' => [
            'CNPJ' => '11222333000181',
            'regTrib' => [
                'opSimpNac' => 1,   // 1-Não optante do Simples Nacional
                'regEspTrib' => 0,  // 0-Nenhum
            ]
        ],
        'toma' => [
            'CPF' => '12345678909',
            'xNome' => 'Tomador de Exemplo'
        ],
        'indDest' => 0,          // 0-O destinatário é o próprio tomador
        'serv' => [
            'locPrest' => ['cLocPrestacao' => '3550308'],
            'cServ' => [
                'cTribNac' => '010101',
                'xDescServ' => 'Descrição do Serviço'
            ]
        ],
        'valores' => [
            'vServPrest' => [
                'vReceb' => 100.00,
                'vServ' => 100.00
            ],
            'trib' => [
                'tribMun' => [
                    'tribISSQN' => 1,
                    'tpRetISSQN' => 1, // Não retido
                    'pAliq' => 5.00
                ],
                'totTrib' => [
                    'indTotTrib' => 0    // 0-Não informar o total de tributos
                ]
            ]
        ]
    ]
]);

// 3. Envie
try {
    $nfseData = $contribuinte->emitir($dps);
    echo "Sucesso! Nota emitida: " . $nfseData->infNfse->numeroNfse;
} catch (\Exception $e) {
    echo "Erro: " . $e->getMessage();
}
```

O CNPJ e o CPF do exemplo são fictícios, mas têm dígitos verificadores válidos: troque o CNPJ de `prest` pelo da sua empresa. Se precisar de outro CPF de teste para o tomador, há o `Nfse\Support\CpfCnpjGenerator` da própria biblioteca ou um [gerador de CPF online](https://codigoaoponto.com/ferramentas/gerador-de-cpf).
