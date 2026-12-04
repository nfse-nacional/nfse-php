<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;
use Nfse\Enums\TipoDeducaoReducao;
use Nfse\Support\DTO\EnumCaster;
use Spatie\DataTransferObject\Attributes\CastWith;
use Spatie\DataTransferObject\Attributes\MapFrom;

class DocumentoDeducaoData extends Dto
{
    /**
     * Chave de NFS-e.
     */
    #[MapFrom('chNFSe')]
    public ?string $chaveNfse = null;

    /**
     * Chave de NF-e.
     */
    #[MapFrom('chNFe')]
    public ?string $chaveNfe = null;

    /**
     * Código IBGE do município emissor da NFS-e municipal antiga.
     */
    #[MapFrom('NFSeMun.cMunNFSeMun')]
    public ?string $codigoMunicipioNfseMunicipal = null;

    /**
     * Número da NFS-e municipal antiga, com 15 dígitos.
     */
    #[MapFrom('NFSeMun.nNFSeMun')]
    public ?string $numeroNfseMunicipal = null;

    /**
     * Código de verificação da NFS-e municipal antiga.
     */
    #[MapFrom('NFSeMun.cVerifNFSeMun')]
    public ?string $codigoVerificacaoNfseMunicipal = null;

    /**
     * Número da NF ou NFS não eletrônica, com 7 dígitos.
     */
    #[MapFrom('NFNFS.nNFS')]
    public ?string $numeroNfNfs = null;

    /**
     * Modelo da NF ou NFS não eletrônica, com 15 dígitos.
     */
    #[MapFrom('NFNFS.modNFS')]
    public ?string $modeloNfNfs = null;

    /**
     * Série da NF ou NFS não eletrônica.
     */
    #[MapFrom('NFNFS.serieNFS')]
    public ?string $serieNfNfs = null;

    /**
     * Número do documento fiscal usado na dedução.
     */
    #[MapFrom('nDocFisc')]
    public ?string $numeroDocumentoFiscal = null;

    /**
     * Número do documento não fiscal usado na dedução.
     */
    #[MapFrom('nDoc')]
    public ?string $numeroDocumentoNaoFiscal = null;

    /**
     * Tipo de dedução/redução.
     */
    #[MapFrom('tpDedRed'), CastWith(EnumCaster::class, enumType: TipoDeducaoReducao::class)]
    public ?TipoDeducaoReducao $tipoDeducaoReducao = null;

    /**
     * Descrição de outras deduções.
     */
    #[MapFrom('xDescOutDed')]
    public ?string $descricaoOutrasDeducoes = null;

    /**
     * Data de emissão do documento.
     */
    #[MapFrom('dtEmiDoc')]
    public ?string $dataEmissaoDocumento = null;

    /**
     * Valor dedutível/redutível.
     */
    #[MapFrom('vDedutivelRedutivel')]
    public ?float $valorDedutivelRedutivel = null;

    /**
     * Valor de dedução/redução.
     */
    #[MapFrom('vDeducaoReducao')]
    public ?float $valorDeducaoReducao = null;

    /**
     * Informações do fornecedor.
     */
    #[MapFrom('fornec')]
    public ?FornecedorData $fornecedor = null;
}
