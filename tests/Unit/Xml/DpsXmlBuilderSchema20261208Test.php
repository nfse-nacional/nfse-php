<?php

namespace Nfse\Tests\Unit\Xml;

use DateTimeImmutable;
use Nfse\Dto\Nfse\DpsData;
use Nfse\Enums\TipoAmbiente;
use Nfse\Support\IdGenerator;
use Nfse\Validator\DpsValidator;
use Nfse\Xml\DpsXmlBuilder;
use Nfse\Xml\SchemaDps;

function dpsSchema20261208(array $infDps = [], ?string $versao = '1.02'): DpsData
{
    return new DpsData([
        '@attributes' => ['versao' => $versao],
        'infDPS' => array_replace([
            '@attributes' => ['Id' => IdGenerator::generateDpsId('12345678000199', '3550308', '1', '1001')],
            'tpAmb' => 2,
            'dhEmi' => '2026-12-10T10:00:00-03:00',
            'verAplic' => '1.0',
            'serie' => '1',
            'nDPS' => '1001',
            'dCompet' => '2026-12-10',
            'tpEmit' => 1,
            'finNFSe' => '0',
            'cLocEmi' => '3550308',
            'prest' => [
                'CNPJ' => '12345678000199',
                'IM' => '12345',
                'xNome' => 'Prestador Exemplo Ltda',
                'regTrib' => [
                    'opSimpNac' => 3,
                    'regEspTrib' => 0,
                ],
            ],
            'toma' => [
                'CPF' => '11122233344',
                'xNome' => 'Tomador Exemplo',
                'end' => [
                    'endNac' => [
                        'cMun' => '3550308',
                        'CEP' => '01001000',
                    ],
                    'xLgr' => 'Rua do Tomador',
                    'nro' => '10',
                    'xBairro' => 'Centro',
                ],
            ],
            'indDest' => 0,
            'serv' => [
                'locPrest' => ['cLocPrestacao' => '3550308'],
                'cServ' => [
                    'cTribNac' => '010201',
                    'xDescServ' => 'Analise de sistemas',
                    'cNBS' => '112011000',
                ],
            ],
            'valores' => [
                'vServPrest' => ['vServ' => 1000.00],
                'trib' => [
                    'tribMun.tribISSQN' => 1,
                    'tribMun.tpRetISSQN' => 1,
                    'tribMun.pAliq' => 5.00,
                    'totTrib.indTotTrib' => 0,
                ],
            ],
        ], $infDps),
    ]);
}

function condominioSchema20261208(): array
{
    return [
        'serv' => [
            'locPrest' => ['cLocPrestacao' => '3550308'],
            'cServ' => [
                'cTribNac' => '990501',
                'xDescServ' => 'Administracao de condominio',
                'cNBS' => '112011000',
            ],
        ],
        'IBSCBS' => [
            'cIndOp' => '010101',
            'condominios' => [
                'dVencOrig' => '2026-12-10',
                'gCobranca' => [
                    [
                        'tpCobranca' => '99',
                        'xTpCobranca' => 'Taxa de obra',
                        'vCobranca' => 800.5,
                    ],
                ],
                'gDesconto' => [
                    [
                        'tpDesconto' => '1',
                        'vDesconto' => 50,
                        'xTpDesconto' => 'Pontualidade',
                    ],
                ],
            ],
            'valores' => [
                'trib' => [
                    'CST' => '000',
                    'cClassTrib' => '000001',
                ],
            ],
        ],
    ];
}

it('grava versao 1.02 e valida no pacote 20261208', function () {
    $xml = (new DpsXmlBuilder('20261208'))->build(dpsSchema20261208());

    expect($xml)->toStartWith('<DPS xmlns="http://www.sped.fazenda.gov.br/nfse" versao="1.02">')
        ->and($xml)->toContain('</toma><indDest>0</indDest><serv>')
        ->and(validarContraSchema($xml, 'DPS_v1.02.xsd', '20261208'))->toBeTrue();
});

it('o pacote 20261208 recusa a DPS com versao 1.01', function () {
    $xml = (new DpsXmlBuilder('20261208'))->build(dpsSchema20261208([], '1.01'));

    expect($xml)->toContain('versao="1.01"')
        ->and(validarContraSchema($xml, 'DPS_v1.02.xsd', '20261208'))->toBeFalse();
});

it('sem versao na DPS grava a versao padrao do pacote', function () {
    $dps = dpsSchema20261208([], null);

    expect((new DpsXmlBuilder('20261208'))->build($dps))->toContain('versao="1.02"')
        ->and((new DpsXmlBuilder('20261124'))->build($dps))->toContain('versao="1.01"')
        ->and((new DpsXmlBuilder('20260209'))->build($dps))->toContain('versao="1.01"');
});

it('grava xTpDesconto antes de vDesconto no pacote 20261208', function () {
    $dps = dpsSchema20261208(condominioSchema20261208());

    $xml = (new DpsXmlBuilder('20261208'))->build($dps);

    expect($xml)->toContain('<gDesconto><tpDesconto>1</tpDesconto><xTpDesconto>Pontualidade</xTpDesconto><vDesconto>50.00</vDesconto></gDesconto>')
        ->and(validarContraSchema($xml, 'DPS_v1.02.xsd', '20261208'))->toBeTrue();

    $dps->versao = '1.01';
    $xmlAnterior = (new DpsXmlBuilder('20261124'))->build($dps);

    expect($xmlAnterior)->toContain('<gDesconto><tpDesconto>1</tpDesconto><vDesconto>50.00</vDesconto><xTpDesconto>Pontualidade</xTpDesconto></gDesconto>')
        ->and(validarContraSchema($xmlAnterior, 'DPS_v1.01.xsd', '20261124'))->toBeTrue();
});

it('grava no pacote 20261208 os mesmos grupos do 20261124', function () {
    $dps = dpsSchema20261208(condominioSchema20261208());

    $xml = (new DpsXmlBuilder('20261208'))->build($dps);
    $dps->versao = '1.01';
    $xmlAnterior = (new DpsXmlBuilder('20261124'))->build($dps);

    $semDiferencas = fn (string $xml) => preg_replace(
        ['/ versao="1\.0[12]"/', '/<gDesconto>.*?<\/gDesconto>/'],
        '',
        $xml
    );

    expect($semDiferencas($xml))->toBe($semDiferencas($xmlAnterior));
});

it('o validador aceita 1.02 so no pacote 20261208', function () {
    $validador = new DpsValidator;

    expect($validador->validate(dpsSchema20261208(), '20261208')->isValid)->toBeTrue();

    $recusada = $validador->validate(dpsSchema20261208([], '1.01'), '20261208');
    expect($recusada->isValid)->toBeFalse()
        ->and($recusada->errors)->toContain('A versão da DPS deve ser 1.02 no pacote 20261208 (TVerNFSe).');

    $semVersao = $validador->validate(dpsSchema20261208([], null), '20261208');
    expect($semVersao->errors)->toContain('O atributo versao da DPS é obrigatório (1.02).');

    $anterior = $validador->validate(dpsSchema20261208(), '20261124');
    expect($anterior->isValid)->toBeFalse()
        ->and($anterior->errors)->toContain('A versão da DPS deve ser 1.00 ou 1.01 conforme o schema (TVerNFSe).');
});

it('o validador limita gAjusteBCLocImoveis a 10 por unidade no pacote 20261208', function () {
    $ajustes = array_fill(0, 11, [
        'tpAjusteBCLocImoveis' => '1',
        'vAjusteBCLocImoveis' => 1.00,
    ]);
    $dps = dpsSchema20261208([
        'IBSCBS' => [
            'cIndOp' => '010101',
            'imovel' => [
                'gUnidImob' => [
                    ['inscImobFisc' => '123', 'gAjusteBCLocImoveis' => $ajustes],
                ],
            ],
            'valores' => [
                'trib' => [
                    'CST' => '000',
                    'cClassTrib' => '000001',
                ],
            ],
        ],
    ]);

    $mensagem = 'Cada unidade imobiliária admite no máximo 10 ajustes de base de cálculo da locação (gAjusteBCLocImoveis) no pacote 20261208.';

    expect((new DpsValidator)->validate($dps, '20261208')->errors)->toContain($mensagem);

    $dps->versao = '1.01';
    expect((new DpsValidator)->validate($dps, '20261124')->errors)->not->toContain($mensagem);
});

it('o pacote 20261208 entra por data so na homologacao', function () {
    expect(SchemaDps::padrao(TipoAmbiente::Homologacao, new DateTimeImmutable('2026-12-07')))->toBe('20261124')
        ->and(SchemaDps::padrao(TipoAmbiente::Homologacao, new DateTimeImmutable('2026-12-08')))->toBe('20261208')
        ->and(SchemaDps::padrao(TipoAmbiente::Producao, new DateTimeImmutable('2026-12-10')))->toBe('20261124')
        ->and(SchemaDps::resolver('20261208', TipoAmbiente::Producao, new DateTimeImmutable('2026-12-10')))->toBe('20261208')
        ->and(SchemaDps::estrutura('20261208'))->toBe('20261124')
        ->and(SchemaDps::estrutura('20261020'))->toBe('20261020')
        ->and(SchemaDps::versoesDps('20261208'))->toBe(['1.02'])
        ->and(SchemaDps::versoesDps('20261124'))->toBe(['1.00', '1.01'])
        ->and(SchemaDps::versaoDpsPadrao('20261208'))->toBe('1.02')
        ->and(SchemaDps::versaoDpsPadrao('20260209'))->toBe('1.01')
        ->and(is_file(SchemaDps::pasta('20261208').'/DPS_v1.02.xsd'))->toBeTrue();
});

it('o pacote 20261208 informado na chamada monta a DPS em producao', function () {
    $builder = new DpsXmlBuilder(SchemaDps::resolver('20261208', TipoAmbiente::Producao, new DateTimeImmutable('2026-12-10')));
    $dps = new DpsData([
        'infDPS' => [
            '@attributes' => ['Id' => 'DPS123'],
            'tpAmb' => 2,
        ],
    ]);

    expect($builder->build($dps))->toContain('versao="1.02"');
});
