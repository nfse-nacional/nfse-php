<?php

namespace Nfse\Tests\Unit\Xml;

use Nfse\Dto\Nfse\DpsData;
use Nfse\Support\IdGenerator;
use Nfse\Xml\DpsXmlBuilder;

it('grava vDedRed e gReeRepRes no pacote 20260209', function () {
    $dps = new DpsData([
        '@attributes' => ['versao' => '1.01'],
        'infDPS' => [
            '@attributes' => ['Id' => IdGenerator::generateDpsId('12345678000199', '3550308', '1', '1001')],
            'tpAmb' => 1,
            'dhEmi' => '2026-11-26T10:00:00-03:00',
            'verAplic' => '1.0',
            'serie' => '1',
            'nDPS' => '1001',
            'dCompet' => '2026-11-26',
            'tpEmit' => 1,
            'cLocEmi' => '3550308',
            'prest' => [
                'CNPJ' => '12345678000199',
                'regTrib' => [
                    'opSimpNac' => 1,
                    'regEspTrib' => 0,
                ],
            ],
            'serv' => [
                'locPrest' => ['cLocPrestacao' => '3550308'],
                'cServ' => [
                    'cTribNac' => '010201',
                    'xDescServ' => 'Analise de sistemas',
                    'cNBS' => '115031000',
                ],
            ],
            'valores' => [
                'vServPrest' => ['vServ' => 100.00],
                'vDedRed' => ['vDR' => 10.00],
                'trib' => [
                    'tribMun' => [
                        'tribISSQN' => 1,
                        'tpRetISSQN' => 1,
                    ],
                    'totTrib' => ['indTotTrib' => 0],
                ],
            ],
            'IBSCBS' => [
                'finNFSe' => '0',
                'cIndOp' => '100301',
                'indDest' => 0,
                'valores' => [
                    'gReeRepRes' => [
                        'documentos' => [[
                            'docOutro' => [
                                'nDoc' => '123',
                                'xDoc' => 'Recibo',
                            ],
                            'dtEmiDoc' => '2026-02-01',
                            'dtCompDoc' => '2026-02-01',
                            'tpReeRepRes' => '01',
                            'vlrReeRepRes' => 10.00,
                        ]],
                    ],
                    'trib' => [
                        'CST' => '000',
                        'cClassTrib' => '000001',
                    ],
                ],
            ],
        ],
    ]);

    $xml = (new DpsXmlBuilder('20260209'))->build($dps);

    expect($xml)->toContain('<vDedRed><vDR>10.00</vDR></vDedRed>')
        ->and($xml)->toContain('<gReeRepRes><documentos><docOutro><nDoc>123</nDoc><xDoc>Recibo</xDoc></docOutro>')
        ->and($xml)->toContain('<xDescServ>Analise de sistemas</xDescServ><cNBS>115031000</cNBS>')
        ->and($xml)->toContain('<IBSCBS><finNFSe>0</finNFSe><cIndOp>100301</cIndOp><indDest>0</indDest>')
        ->and($xml)->toContain('<gIBSCBS><CST>000</CST><cClassTrib>000001</cClassTrib></gIBSCBS>')
        ->and($xml)->toContain('<tpEmit>1</tpEmit><cLocEmi>3550308</cLocEmi>')
        ->and($xml)->not->toContain('<vAjusteBC>')
        ->and($xml)->not->toContain('<bensMoveis>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});

it('grava o número do documento fiscal na dedução', function () {
    $xml = xmlDeducao20260209([
        'nDocFisc' => 'NF-123',
        'tpDedRed' => '1',
        'dtEmiDoc' => '2026-02-01',
        'vDedutivelRedutivel' => 10.00,
        'vDeducaoReducao' => 10.00,
    ], '1002');

    expect($xml)->toContain('<nDocFisc>NF-123</nDocFisc>')
        ->and($xml)->not->toContain('<chNFSe>')
        ->and($xml)->not->toContain('<chNFe>')
        ->and($xml)->not->toContain('<nDoc>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});

it('grava o número do documento não fiscal na dedução', function () {
    $xml = xmlDeducao20260209([
        'nDoc' => 'REC-9',
        'tpDedRed' => '1',
        'dtEmiDoc' => '2026-02-01',
        'vDedutivelRedutivel' => 10.00,
        'vDeducaoReducao' => 10.00,
    ], '1003');

    expect($xml)->toContain('<docDedRed><nDoc>REC-9</nDoc>')
        ->and($xml)->not->toContain('<chNFSe>')
        ->and($xml)->not->toContain('<nDocFisc>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});

it('grava a NFS-e municipal antiga no documento de dedução', function () {
    $xml = xmlDeducao20260209([
        'NFSeMun' => [
            'cMunNFSeMun' => '3550308',
            'nNFSeMun' => '000000000000123',
            'cVerifNFSeMun' => 'ABC123',
        ],
        'tpDedRed' => '1',
        'dtEmiDoc' => '2026-02-01',
        'vDedutivelRedutivel' => 10.00,
        'vDeducaoReducao' => 10.00,
    ], '1004');

    expect($xml)->toContain('<NFSeMun><cMunNFSeMun>3550308</cMunNFSeMun><nNFSeMun>000000000000123</nNFSeMun><cVerifNFSeMun>ABC123</cVerifNFSeMun></NFSeMun>')
        ->and($xml)->not->toContain('<chNFSe>')
        ->and($xml)->not->toContain('<chNFe>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});

it('grava o fornecedor no documento de dedução', function () {
    $xml = xmlDeducao20260209([
        'chNFSe' => '12345678901234567890123456789012345678901234567890',
        'tpDedRed' => '2',
        'dtEmiDoc' => '2026-02-01',
        'vDedutivelRedutivel' => 40.00,
        'vDeducaoReducao' => 20.00,
        'fornec' => [
            'CNPJ' => '99888777000155',
            'xNome' => 'Fornecedor Silva',
            'end' => [
                'endNac' => [
                    'cMun' => '3550308',
                    'CEP' => '01310100',
                ],
                'xLgr' => 'Avenida Paulista',
                'nro' => '1000',
                'xBairro' => 'Bela Vista',
            ],
        ],
    ], '1006');

    expect($xml)->toContain('<fornec><CNPJ>99888777000155</CNPJ><xNome>Fornecedor Silva</xNome><end><endNac><cMun>3550308</cMun><CEP>01310100</CEP></endNac><xLgr>Avenida Paulista</xLgr><nro>1000</nro><xBairro>Bela Vista</xBairro></end></fornec>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});

function xmlDeducao20260209(array $documento, string $numero): string
{
    $dps = new DpsData([
        '@attributes' => ['versao' => '1.01'],
        'infDPS' => [
            '@attributes' => ['Id' => IdGenerator::generateDpsId('12345678000199', '3550308', '1', $numero)],
            'tpAmb' => 1,
            'dhEmi' => '2026-11-26T10:00:00-03:00',
            'verAplic' => '1.0',
            'serie' => '1',
            'nDPS' => $numero,
            'dCompet' => '2026-11-26',
            'tpEmit' => 1,
            'cLocEmi' => '3550308',
            'prest' => [
                'CNPJ' => '12345678000199',
                'regTrib' => ['opSimpNac' => 1, 'regEspTrib' => 0],
            ],
            'serv' => [
                'locPrest' => ['cLocPrestacao' => '3550308'],
                'cServ' => [
                    'cTribNac' => '010201',
                    'xDescServ' => 'Analise de sistemas',
                    'cNBS' => '115031000',
                ],
            ],
            'valores' => [
                'vServPrest' => ['vServ' => 100.00],
                'vDedRed' => ['documentos' => [$documento]],
                'trib' => [
                    'tribMun' => ['tribISSQN' => 1, 'tpRetISSQN' => 1],
                    'totTrib' => ['indTotTrib' => 0],
                ],
            ],
            'IBSCBS' => [
                'finNFSe' => '0',
                'cIndOp' => '100301',
                'indDest' => 0,
                'valores' => ['trib' => ['CST' => '000', 'cClassTrib' => '000001']],
            ],
        ],
    ]);

    return (new DpsXmlBuilder('20260209'))->build($dps);
}

it('grava a NF ou NFS não eletrônica no documento de dedução', function () {
    $xml = xmlDeducao20260209([
        'NFNFS' => [
            'nNFS' => '0000123',
            'modNFS' => '000000000000001',
            'serieNFS' => 'A1',
        ],
        'tpDedRed' => '1',
        'dtEmiDoc' => '2026-02-01',
        'vDedutivelRedutivel' => 10.00,
        'vDeducaoReducao' => 10.00,
    ], '1005');

    expect($xml)->toContain('<NFNFS><nNFS>0000123</nNFS><modNFS>000000000000001</modNFS><serieNFS>A1</serieNFS></NFNFS>')
        ->and($xml)->not->toContain('<chNFSe>')
        ->and($xml)->not->toContain('<chNFe>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});