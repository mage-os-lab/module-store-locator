<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Console\Command;

use Magento\Framework\Serialize\Serializer\Json;
use MageOS\StoreLocator\Api\Data\StoreInterface;
use MageOS\StoreLocator\Api\Data\StoreInterfaceFactory;
use MageOS\StoreLocator\Api\StoreRepositoryInterface;
use MageOS\StoreLocator\Model\ResourceModel\Store\CollectionFactory;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Opt-in demo data generator. NOT executed on setup:upgrade — run manually with
 * `bin/magento storelocator:demo:create` to populate example stores for a demo.
 */
class CreateSampleData extends Command
{
    private const WEEKDAYS = '09:00-18:00';
    private const SATURDAY = '09:00-13:00';

    public function __construct(
        private readonly StoreRepositoryInterface $storeRepository,
        private readonly StoreInterfaceFactory $storeFactory,
        private readonly CollectionFactory $collectionFactory,
        private readonly Json $json,
        ?string $name = null
    ) {
        parent::__construct($name);
    }

    protected function configure(): void
    {
        $this->setName('storelocator:demo:create')
            ->setDescription('Create demo Store Locator locations (opt-in, never runs on install).');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $created = 0;
        $skipped = 0;

        foreach ($this->getSampleStores() as $position => $data) {
            if ($this->exists($data['name'])) {
                $output->writeln(sprintf('<comment>Skipped (already exists):</comment> %s', $data['name']));
                $skipped++;
                continue;
            }

            try {
                /** @var StoreInterface $store */
                $store = $this->storeFactory->create();
                $store->setName($data['name'])
                    ->setStatus(1)
                    ->setPosition($position)
                    ->setStreet($data['street'])
                    ->setCity($data['city'])
                    ->setPostcode($data['postcode'])
                    ->setRegion($data['region'])
                    ->setCountryId($data['country'])
                    ->setLatitude($data['lat'])
                    ->setLongitude($data['lng'])
                    ->setPhone($data['phone'])
                    ->setEmail($data['email'])
                    ->setWebsite('https://example.com')
                    ->setOpeningHours($this->json->serialize($this->defaultHours()));
                $this->storeRepository->save($store);
                $output->writeln(sprintf('<info>Created:</info> %s', $data['name']));
                $created++;
            } catch (\Exception $e) {
                $output->writeln(sprintf('<error>Failed %s: %s</error>', $data['name'], $e->getMessage()));
            }
        }

        $output->writeln(sprintf('<info>Done. %d created, %d skipped.</info>', $created, $skipped));

        return Command::SUCCESS;
    }

    private function exists(string $name): bool
    {
        return (bool) $this->collectionFactory->create()
            ->addFieldToFilter(StoreInterface::NAME, $name)
            ->getSize();
    }

    private function defaultHours(): array
    {
        return [
            'monday' => self::WEEKDAYS,
            'tuesday' => self::WEEKDAYS,
            'wednesday' => self::WEEKDAYS,
            'thursday' => self::WEEKDAYS,
            'friday' => self::WEEKDAYS,
            'saturday' => self::SATURDAY,
            'sunday' => '',
        ];
    }

    private function getSampleStores(): array
    {
        return [
            [
                'name' => 'London - City Center',
                'street' => '10 Oxford Street',
                'city' => 'London', 'postcode' => 'W1D 1BS', 'region' => 'England', 'country' => 'GB',
                'lat' => 51.5074, 'lng' => -0.1278,
                'phone' => '+44 20 1234 5678', 'email' => 'london@example.com',
            ],
            [
                'name' => 'New York - Manhattan',
                'street' => '350 5th Avenue',
                'city' => 'New York', 'postcode' => '10118', 'region' => 'NY', 'country' => 'US',
                'lat' => 40.7128, 'lng' => -74.0060,
                'phone' => '+1 212 555 0100', 'email' => 'newyork@example.com',
            ],
            [
                'name' => 'Paris - Opéra',
                'street' => '8 Boulevard des Capucines',
                'city' => 'Paris', 'postcode' => '75009', 'region' => 'Île-de-France', 'country' => 'FR',
                'lat' => 48.8566, 'lng' => 2.3522,
                'phone' => '+33 1 23 45 67 89', 'email' => 'paris@example.com',
            ],
            [
                'name' => 'Berlin - Mitte',
                'street' => 'Unter den Linden 77',
                'city' => 'Berlin', 'postcode' => '10117', 'region' => 'Berlin', 'country' => 'DE',
                'lat' => 52.5200, 'lng' => 13.4050,
                'phone' => '+49 30 1234567', 'email' => 'berlin@example.com',
            ],
            [
                'name' => 'Tokyo - Shibuya',
                'street' => '2-1 Dogenzaka',
                'city' => 'Tokyo', 'postcode' => '150-0043', 'region' => 'Tokyo', 'country' => 'JP',
                'lat' => 35.6595, 'lng' => 139.7005,
                'phone' => '+81 3 1234 5678', 'email' => 'tokyo@example.com',
            ],
        ];
    }
}
