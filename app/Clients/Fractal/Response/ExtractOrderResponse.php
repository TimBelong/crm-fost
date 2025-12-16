<?php

declare(strict_types=1);

namespace App\Clients\Fractal\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Serializer\Attribute\SerializedPath;

class ExtractOrderResponse extends BaseResponse
{
    public function __construct(
        #[SerializedPath('[pdf_file_name]')]
        #[SerializedName('pdf_file_path')]
        public ?string $pdfFileName = null,
        #[SerializedPath('[Objednavka cislo]')]
        #[SerializedName('Objednavka cislo')]
        public ?string $orderNumber = null,
        #[SerializedPath('[Prodejna]')]
        #[SerializedName('Prodejna')]
        public ?string $branch = null,
        #[SerializedPath('[Nakladove stredisko]')]
        #[SerializedName('Nakladove stredisko')]
        public ?string $branch_1 = null,
        #[SerializedPath('[Dodaci adresa]')]
        #[SerializedName('Dodaci adresa')]
        public ?string $deliveryAddress = null,
        #[SerializedPath('[Misto vykonu Pobocka Lidlu]')]
        #[SerializedName('Misto vykonu Pobocka Lidlu')]
        public ?string $deliveryAddress1 = null,
        #[SerializedPath('[Kumulativni objednavka]')]
        #[SerializedName('Kumulativni objednavka')]
        public ?string $cumulativeOrder = null,
        #[SerializedPath('[Termin vyjezdu do]')]
        #[SerializedName('Termin vyjezdu do')]
        public ?string $visitDate = null,
        #[SerializedPath('[Provest do]')]
        #[SerializedName('Provest do')]
        public ?string $visitDate1 = null,
        #[SerializedPath('[Inv predmet]')]
        #[SerializedName('Inv predmet')]
        public ?string $note = null,
        #[SerializedPath('[Typ problemu]')]
        #[SerializedName('Typ problemu')]
        public ?string $note1 = null,
        #[SerializedPath('[Emailova adresa]')]
        #[SerializedName('Emailova adresa')]
        public ?string $mail = null,
    ) {
    }

    public function getPdfFileName(): ?string
    {
        return $this->pdfFileName;
    }

    public function getOrderNumber(): ?string
    {
        return $this->orderNumber;
    }

    public function getBranch(): ?string
    {
        return $this->branch;
    }

    public function getDeliveryAddress(): ?string
    {
        return $this->deliveryAddress;
    }

    public function getCumulativeOrder(): ?string
    {
        return $this->cumulativeOrder;
    }

    public function getVisitDate(): ?string
    {
        return $this->visitDate;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    /**
     * @return string|null
     */
    public function getBranch1(): ?string
    {
        return $this->branch_1;
    }

    /**
     * @param string|null $branch_1
     *
     * @return ExtractOrderResponse
     */
    public function setBranch1(?string $branch_1): ExtractOrderResponse
    {
        $this->branch_1 = $branch_1;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDeliveryAddress1(): ?string
    {
        return $this->deliveryAddress1;
    }

    /**
     * @param string|null $deliveryAddress1
     *
     * @return ExtractOrderResponse
     */
    public function setDeliveryAddress1(?string $deliveryAddress1): ExtractOrderResponse
    {
        $this->deliveryAddress1 = $deliveryAddress1;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getVisitDate1(): ?string
    {
        return $this->visitDate1;
    }

    /**
     * @param string|null $visitDate1
     *
     * @return ExtractOrderResponse
     */
    public function setVisitDate1(?string $visitDate1): ExtractOrderResponse
    {
        $this->visitDate1 = $visitDate1;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getNote1(): ?string
    {
        return $this->note1;
    }

    /**
     * @param string|null $note1
     *
     * @return ExtractOrderResponse
     */
    public function setNote1(?string $note1): ExtractOrderResponse
    {
        $this->note1 = $note1;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getMail(): ?string
    {
        return $this->mail;
    }

    /**
     * @param string|null $mail
     *
     * @return ExtractOrderResponse
     */
    public function setMail(?string $mail): ExtractOrderResponse
    {
        $this->mail = $mail;

        return $this;
    }
}