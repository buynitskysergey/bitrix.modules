<?php

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Sign\Access\Model\UserModelRepository;
use Bitrix\Sign\Access\Service\AccessService;
use Bitrix\Sign\Access\Service\SelectorSourceAccessService;
use Bitrix\Sign\Serializer\ItemPropertyJsonSerializer;
use Bitrix\Sign\Service;
use Bitrix\Sign\Config;
use Bitrix\Sign\Contract;
use Bitrix\Sign\Connector;
use Bitrix\Sign\Repository;
use Bitrix\Sign\Callback;
use Bitrix\Sign\Service\Sign\Document\GroupService;
use Bitrix\Sign\Service\CounterService;
use Bitrix\Sign\Util;

return [
	'controllers' => [
		'value' => [
			'namespaces' => [
				'\\Bitrix\\Sign\\Controller' => 'api',
				'\\Bitrix\\Sign\\Controllers\\V1' => 'api_v1',
			],
			'defaultNamespace' => '\\Bitrix\\Sign\\Controller',
		],
		'readonly' => true,
	],
	'rest' => [
		'value' => [
			'defaultNamespace' => '\\Bitrix\\Sign\\Rest\\V3\\Controller',
		],
		'readonly' => true,
	],
	'ui.uploader' => [
		'value' => [
			'allowUseControllers' => true,
		],
		'readonly' => true,
	],
	'service.address' => [
		'value' => [
			'ru' => 'https://sign.bitrix24.ru',
			'by' => 'https://sign.bitrix24.ru',

			'eu' => 'https://sign.bitrix24.eu',
			'de' => 'https://sign.bitrix24.eu',
			'fr' => 'https://sign.bitrix24.eu',
			'it' => 'https://sign.bitrix24.eu',
			'pl' => 'https://sign.bitrix24.eu',
			'uk' => 'https://sign.bitrix24.eu',
			'ur' => 'https://sign.bitrix24.eu',
			'md' => 'https://sign.bitrix24.eu',

			'us' => 'https://sign.bitrix24.com',
			'en' => 'https://sign.bitrix24.com',
			'br' => 'https://sign.bitrix24.com',
			'la' => 'https://sign.bitrix24.com',
			'tr' => 'https://sign.bitrix24.com',
			'jp' => 'https://sign.bitrix24.com',
			'tc' => 'https://sign.bitrix24.com',
			'sc' => 'https://sign.bitrix24.com',
			'hi' => 'https://sign.bitrix24.com',
			'vn' => 'https://sign.bitrix24.com',
			'id' => 'https://sign.bitrix24.com',
			'ms' => 'https://sign.bitrix24.com',
			'th' => 'https://sign.bitrix24.com',
			'cn' => 'https://sign.bitrix24.com',
			'in' => 'https://sign.bitrix24.com',
			'co' => 'https://sign.bitrix24.com',
			'mx' => 'https://sign.bitrix24.com',
			'ar' => 'https://sign.bitrix24.com',
			'ae' => 'https://sign.bitrix24.com',
		],
		'readonly' => true,
	],
	'bitrix.service.domain.address' => [
		'value' => [
			'by' => 'https://www.bitrix24.ru',
			'ru' => 'https://www.bitrix24.by',

			'eu' => 'https://www.bitrix24.eu',
			'de' => 'https://www.bitrix24.de',
			'fr' => 'https://www.bitrix24.fr',
			'it' => 'https://www.bitrix24.it',
			'pl' => 'https://www.bitrix24.pl',
			'uk' => 'https://www.bitrix24.uk',

			'us' => 'https://www.bitrix24.com',
			'en' => 'https://www.bitrix24.com',
			'es' => 'https://www.bitrix24.es',
			'br' => 'https://www.bitrix24.com.br',
			'la' => 'https://www.bitrix24.com',
			'tr' => 'https://www.bitrix24.com.tr',
			'jp' => 'https://www.bitrix24.jp',
			'tc' => 'https://www.bitrix24.cn',
			'sc' => 'https://www.bitrix24.com',
			'hi' => 'https://www.bitrix24.com',
			'vn' => 'https://www.bitrix24.vn',
			'id' => 'https://www.bitrix24.id',
			'ms' => 'https://www.bitrix24.com',
			'th' => 'https://www.bitrix24.com',
			'cn' => 'https://www.bitrix24.cn',
			'in' => 'https://www.bitrix24.in',
			'co' => 'https://www.bitrix24.co',
			'mx' => 'https://www.bitrix24.mx',
			'ar' => 'https://www.bitrix24.ae',
			'ae' => 'https://www.bitrix24.ae',
			'md' => 'https://www.bitrix24.md',
		],
		'readonly' => true,
	],
	'service.b2e.publicity' => [
		'value' => [
			'ru' => true,
			'by' => false,
			'eu' => true,
			'de' => true,
			'fr' => true,
			'it' => true,
			'pl' => true,
			'uk' => true,
			'ur' => true,
			'us' => true,
			'en' => true,
			'br' => true,
			'la' => true,
			'tr' => true,
			'jp' => true,
			'tc' => true,
			'sc' => true,
			'hi' => true,
			'vn' => true,
			'id' => true,
			'ms' => true,
			'th' => true,
			'cn' => true,
			'in' => true,
			'co' => true,
			'mx' => true,
			'ar' => true,
			'ae' => true,
			'md' => true,
		],
		'readonly' => true,
	],
	'service.b2e.init-by-employee.publicity' => [
		'value' => [
			'ru' => true,
			'by' => false,
			'eu' => false,
			'de' => false,
			'fr' => false,
			'it' => false,
			'pl' => false,
			'uk' => false,
			'ur' => false,
			'us' => false,
			'en' => false,
			'br' => false,
			'la' => false,
			'tr' => false,
			'jp' => false,
			'tc' => false,
			'sc' => false,
			'hi' => false,
			'vn' => false,
			'id' => false,
			'ms' => false,
			'th' => false,
			'cn' => false,
			'in' => false,
			'co' => false,
			'mx' => false,
			'ar' => false,
			'ae' => false,
			'md' => false,
		],
		'readonly' => true,
	],
	'service.b2e.document-message.publicity' => [
		'value' => [
			'ru' => true,
			'by' => false,
			'eu' => true,
			'de' => true,
			'fr' => true,
			'it' => true,
			'pl' => true,
			'uk' => true,
			'ur' => true,
			'us' => true,
			'en' => true,
			'br' => true,
			'la' => true,
			'tr' => true,
			'jp' => true,
			'tc' => true,
			'sc' => true,
			'hi' => true,
			'vn' => true,
			'id' => true,
			'ms' => true,
			'th' => true,
			'cn' => true,
			'in' => true,
			'co' => true,
			'mx' => true,
			'ar' => true,
			'ae' => true,
			'md' => true,
		],
		'readonly' => true,
	],
	'service.b2e.robot.publicity' => [
		'value' => [
			'ru' => true,
			'by' => false,
			'eu' => true,
			'de' => true,
			'fr' => true,
			'it' => true,
			'pl' => true,
			'uk' => true,
			'ur' => true,
			'us' => true,
			'en' => true,
			'br' => true,
			'la' => true,
			'tr' => true,
			'jp' => true,
			'tc' => true,
			'sc' => true,
			'hi' => true,
			'vn' => true,
			'id' => true,
			'ms' => true,
			'th' => true,
			'cn' => true,
			'in' => true,
			'co' => true,
			'mx' => true,
			'ar' => true,
			'ae' => true,
			'md' => true,
		],
		'readonly' => true,
	],
	'service.b2e.bizproc-chain.publicity' => [
		'value' => [
			'ru' => false,
			'by' => false,
			'eu' => false,
			'de' => false,
			'fr' => false,
			'it' => false,
			'pl' => false,
			'uk' => false,
			'ur' => false,
			'us' => false,
			'en' => false,
			'br' => false,
			'la' => false,
			'tr' => false,
			'jp' => false,
			'tc' => false,
			'sc' => false,
			'hi' => false,
			'vn' => false,
			'id' => false,
			'ms' => false,
			'th' => false,
			'cn' => false,
			'in' => false,
			'co' => false,
			'mx' => false,
			'ar' => false,
			'ae' => false,
			'md' => false,
		],
		'readonly' => true,
	],
	'service.b2e.run-process.publicity' => [
		'value' => [
			'ru' => false,
			'by' => false,
			'eu' => false,
			'de' => false,
			'fr' => false,
			'it' => false,
			'pl' => false,
			'uk' => false,
			'ur' => false,
			'us' => false,
			'en' => false,
			'br' => false,
			'la' => false,
			'tr' => false,
			'jp' => false,
			'tc' => false,
			'sc' => false,
			'hi' => false,
			'vn' => false,
			'id' => false,
			'ms' => false,
			'th' => false,
			'cn' => false,
			'in' => false,
			'co' => false,
			'mx' => false,
			'ar' => false,
			'ae' => false,
			'md' => false,
		],
		'readonly' => true,
	],
	'service.publicity' => [
		'value' => [
			'ru' => true,
			'by' => true,
			'eu' => true,
			'de' => true,
			'fr' => true,
			'it' => true,
			'pl' => true,
			'uk' => true,
			'ur' => true,
			'us' => true,
			'en' => true,
			'br' => true,
			'la' => true,
			'tr' => true,
			'jp' => true,
			'tc' => true,
			'sc' => true,
			'hi' => true,
			'vn' => true,
			'id' => true,
			'ms' => true,
			'th' => true,
			'cn' => true,
			'in' => true,
			'co' => true,
			'mx' => true,
			'ar' => true,
			'ae' => true,
			'md' => true,
		],
		'readonly' => true,
	],
	'service.doc.link' => [
		'value' => '#address#/#doc_hash#/#member_hash#/',
		'readonly' => true,
	],
	'services' => [
		'value' => [
			\Bitrix\Sign\Debug\Logger::class => [
				'constructor' => static fn() => Service\Container::instance()->getLogger(),
			],
			'sign.service.integration.crm.document' => [
				'className' => \Bitrix\Sign\Service\Integration\Crm\BaseDocumentService::class,
				'constructorParams' => static function() {
					return [
						'signDocumentService' => Service\Container::instance()->getDocumentService(),
						'blankService' => Service\Container::instance()->getSignBlankService(),
						'memberService' => Service\Container::instance()->getMemberService(),
					];
				},
			],
			'sign.service.integration.crm.kanban.b2e.entity' => [
				'className' => Service\Integration\Crm\Kanban\B2e\EntityService::class,
			],
			'sign.service.analytic.analytic' => [
				'className' => Service\Analytic\AnalyticService::class,
			],
			'sign.service.counter' => [
				'className' => CounterService::class,
			],
			'sign.service.b2e.kanbanCategory' => [
				'className' => Service\Sign\B2e\KanbanCategoryService::class,
			],
			'sign.service.integration.crm.b2e.document' => [
				'className' => Service\Integration\Crm\B2eDocumentService::class,
			],
			'sign.service.integration.crm.fieldSelector' => [
				'className' => Service\Integration\Crm\FieldSelectorService::class,
			],
			'sign.service.integration.im' => [
				'className' => Service\Integration\Im\ImService::class,
			],
			'sign.service.integration.im.messageTextSanitizer' => [
				'className' => Service\Integration\Im\MessageTextSanitizer::class,
			],
			'sign.service.integration.im.inviteCard' => [
				'className' => Service\Integration\Im\InviteCardService::class,
			],
			'sign.service.hrbotmessage' => [
				'className' => Service\HrBotMessageService::class,
			],
			'sign.service.integration.im.groupChat' => [
				'className' => Service\Integration\Im\GroupChatService::class,
			],
			'sign.service.sign.documentChat.chatTypeConverter' => [
				'className' => Service\Sign\DocumentChat\ChatTypeConverterService::class,
			],
			'sign.service.integration.crm.events' => [
				'className' => \Bitrix\Sign\Service\Integration\Crm\EventHandlerService::class,
			],
			'sign.service.integration.crm.access' => [
				'className' => Service\Integration\Crm\AccessService::class,
			],
			'sign.service.integration.signmobile.member' => [
				'className' => \Bitrix\Sign\Service\Integration\SignMobile\MemberService::class,
			],
			'sign.service.integration.humanresources.structurenode' => [
				'className' => \Bitrix\Sign\Service\Integration\HumanResources\StructureNodeService::class,
			],
			'sign.service.integration.tasks.processingTask' => [
				'className' => Service\Integration\Tasks\ProcessingTaskService::class,
			],
			'sign.service.integration.disk' => [
				'className' => Service\Integration\Disk\DiskService::class,
			],
			'sign.service.integration.bizproc.documentDraftCreator' => [
				'className' => Service\Integration\Bizproc\DocumentDraftCreator::class,
			],
			'sign.service.integration.bizproc.draftFileSourceResolver' => [
				'className' => Service\Integration\Bizproc\DraftFileSourceResolver::class,
			],
			'sign.service.integration.bizproc.draftIdempotencyService' => [
				'className' => Service\Integration\Bizproc\DraftIdempotencyService::class,
			],
			Service\Integration\Socialnetwork\FeedPostService::class => [
				'className' => Service\Integration\Socialnetwork\FeedPostService::class,
			],
			'sign.container' => [
				'className' => Service\Container::class,
			],
			'sign.service.api' => [
				'className' => Service\ApiService::class,
				'constructorParams' => static function() {
					return [
						'apiEndpoint' => Config\Storage::instance()->getApiEndpoint(),
					];
				},
			],
			'sign.service.api.document' => [
				'className' => Service\Api\DocumentService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
						'serializer' => new ItemPropertyJsonSerializer(),
					];
				},
			],
			'sign.service.api.client.domain' => [
				'className' => Service\Api\Client\Domain::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
						'serializer' => new ItemPropertyJsonSerializer(),
					];
				},
			],
			'sign.service.user' => [
				'className' => Service\UserService::class,
			],
			'sign.repository.document' => [
				'className' => Repository\DocumentRepository::class,
			],
			Repository\DocumentRepository::class => [
				'className' => Repository\DocumentRepository::class,
			],
			'sign.repository.entity.file' => [
				'className' => Repository\EntityFileRepository::class,
			],
			'sign.repository.blank' => [
				'className' => Repository\BlankRepository::class,
			],
			'sign.repository.blank.resource' => [
				'className' => Repository\Blank\ResourceRepository::class,
			],
			'sign.repository.block' => [
				'className' => Repository\BlockRepository::class,
				'constructorParams' => static function() {
					return [
						'serializer' => new ItemPropertyJsonSerializer(),
					];
				},
			],
			'sign.service.api.document.page' => [
				'className' => Service\Api\Document\PageService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
					];
				},
			],
			'sign.service.api.document.placeholder' => [
				'className' => Service\Api\Document\ApiDocumentPlaceholderService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
					];
				},
			],
			'sign.service.api.document.signed.file.load' => [
				'className' => Service\Api\Document\SignedFileLoadService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
					];
				},
			],
			'sign.service.api.document.filled.file' => [
				'className' => Service\Api\Document\FilledFileService::class,
				'constructorParams' => static function() {
					// a client of its own and not the shared one: the build of a copy answers only when
					// the service has rendered it, so this is the single call of the portal whose length
					// has to be bound explicitly
					return [
						'api' => new Service\ApiService(
							apiEndpoint: Config\Storage::instance()->getApiEndpoint(),
							streamTimeout: Service\Api\Document\FilledFileService::READ_TIMEOUT,
						),
					];
				},
			],
			'sign.service.handOut.document' => [
				'className' => Service\HandOut\HandOutDocumentService::class,
			],
			'sign.service.handOut.serviceDocument' => [
				'className' => Service\HandOut\ServiceDocumentService::class,
				'constructorParams' => static fn() => [
					'documentRepository' => Service\Container::instance()->getDocumentRepository(),
					'memberRepository' => Service\Container::instance()->getMemberRepository(),
					'memberService' => Service\Container::instance()->getMemberService(),
					'userService' => Service\Container::instance()->getUserService(),
				],
			],
			'sign.service.handOut.recipientEligibility' => [
				'className' => Service\HandOut\RecipientEligibilityService::class,
				'constructorParams' => static fn() => [
					'profileProvider' => Service\Container::instance()->getServiceProfileProvider(),
					'userService' => Service\Container::instance()->getUserService(),
				],
			],
			'sign.service.handOut.issuedFile' => [
				'className' => Service\HandOut\IssuedFileService::class,
				'constructorParams' => static fn() => [
					'fileRepository' => Service\Container::instance()->getFileRepository(),
					'entityFileRepository' => Service\Container::instance()->getEntityFileRepository(),
				],
			],
			'sign.service.handOut.template' => [
				'className' => Service\HandOut\HandOutTemplateService::class,
				'constructorParams' => static fn() => [
					'documentRepository' => Service\Container::instance()->getDocumentRepository(),
					'templateRepository' => Service\Container::instance()->getDocumentTemplateRepository(),
					'templateFolderRepository' => Service\Container::instance()->getTemplateFolderRepository(),
					'blankRepository' => Service\Container::instance()->getBlankRepository(),
				],
			],
			'sign.service.handOut.kitMetadata' => [
				'className' => Service\HandOut\KitMetadataService::class,
				'constructorParams' => static fn() => [
					'serviceDocumentService' => Service\Container::instance()->getHandOutServiceDocumentService(),
					'templateService' => Service\Container::instance()->getHandOutTemplateService(),
				],
			],
			'sign.service.handOut.operationArchive' => [
				'className' => Service\HandOut\OperationArchiveService::class,
				'constructorParams' => static fn() => [
					'serviceDocumentService' => Service\Container::instance()->getHandOutServiceDocumentService(),
					'metadataService' => Service\Container::instance()->getHandOutKitMetadataService(),
					'memberRepository' => Service\Container::instance()->getMemberRepository(),
					'entityFileRepository' => Service\Container::instance()->getEntityFileRepository(),
					'fileRepository' => Service\Container::instance()->getFileRepository(),
					'issuedFileService' => Service\Container::instance()->getHandOutIssuedFileService(),
					'handOutRepository' => Service\Container::instance()->getHandOutRepository(),
				],
			],
			'sign.service.handOut.recipientKitArchive' => [
				'className' => Service\HandOut\RecipientKitArchiveService::class,
				'constructorParams' => static fn() => [
					'serviceDocumentService' => Service\Container::instance()->getHandOutServiceDocumentService(),
					'entityFileRepository' => Service\Container::instance()->getEntityFileRepository(),
					'issuedFileService' => Service\Container::instance()->getHandOutIssuedFileService(),
					'templateService' => Service\Container::instance()->getHandOutTemplateService(),
				],
			],
			'sign.service.handOut.queue' => [
				'className' => Service\HandOut\HandOutQueueService::class,
				'constructorParams' => static fn() => [
					'handOutRepository' => Service\Container::instance()->getHandOutRepository(),
					'logger' => Service\Container::instance()->getLogger('HandOut'),
					'chatMessageService' => Service\Container::instance()->getHandOutChatMessageService(),
					'sourceRepository' => new Repository\HandOut\SourceRepository(),
					'queueWakeupService' => null,
						'operationArchiveService' => Service\Container::instance()->getHandOutOperationArchiveService(),
					'fileRepository' => Service\Container::instance()->getFileRepository(),
				],
			],
			'sign.service.sign.wizard.operation' => [
				'className' => Service\Sign\Wizard\WizardOperationService::class,
			],
			'sign.service.handOut.chatMessage' => [
				'className' => Service\HandOut\ChatMessageService::class,
				'constructorParams' => static fn() => [
					'imService' => Service\Container::instance()->getImService(),
					'handOutRepository' => Service\Container::instance()->getHandOutRepository(),
					'serviceDocumentService' => Service\Container::instance()->getHandOutServiceDocumentService(),
					'templateService' => Service\Container::instance()->getHandOutTemplateService(),
					'userService' => Service\Container::instance()->getUserService(),
					'urlGenerator' => Service\Container::instance()->getUrlGeneratorService(),
					'sanitizer' => Service\Container::instance()->getMessageTextSanitizer(),
					'hrBot' => new Service\Integration\Imbot\HrBot(),
				],
			],
			'sign.service.handOut.composition' => [
				'className' => Service\HandOut\CompositionService::class,
				'constructorParams' => static fn() => [
					'handOutRepository' => Service\Container::instance()->getHandOutRepository(),
				],
			],
			'sign.service.handOut.result' => [
				'className' => Service\HandOut\ResultService::class,
				'constructorParams' => static fn() => [
					'handOutRepository' => Service\Container::instance()->getHandOutRepository(),
					'compositionService' => Service\Container::instance()->getHandOutCompositionService(),
					'metadataService' => Service\Container::instance()->getHandOutKitMetadataService(),
					'userService' => Service\Container::instance()->getUserService(),
				],
			],
			'sign.service.handOut.issuedRecord' => [
				'className' => Service\HandOut\IssuedRecordService::class,
				'constructorParams' => static fn() => [
					'handOutRepository' => Service\Container::instance()->getHandOutRepository(),
					'documentRepository' => Service\Container::instance()->getDocumentRepository(),
					'memberRepository' => Service\Container::instance()->getMemberRepository(),
					'entityFileRepository' => Service\Container::instance()->getEntityFileRepository(),
					'sourceRepository' => new Repository\HandOut\SourceRepository(),
					'issuedRecordRepository' => new Repository\HandOut\IssuedRecordRepository(),
				],
			],
			'sign.repository.handOut' => [
				'className' => Repository\HandOut\HandOutRepository::class,
			],
			'sign.service.api.document.signing' => [
				'className' => Service\Api\Document\SigningService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
						'serializer' => new ItemPropertyJsonSerializer(),
					];
				},
			],
			'sign.service.api.document.field' => [
				'className' => Service\Api\Document\FieldService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
						'serializer' => new ItemPropertyJsonSerializer(),
					];
				},
			],
			'sign.service.api.document.protocolSignatureInfo' => [
				'className' => Service\Api\Document\ProtocolSignatureInfoService::class,
				'constructorParams' => static fn() => [
					'api' => new Service\ApiService(
						apiEndpoint: Config\Storage::instance()->getApiEndpoint(),
						timeout: Service\Api\Document\ProtocolSignatureInfoService::REQUEST_TIMEOUT,
						streamTimeout: Service\Api\Document\ProtocolSignatureInfoService::REQUEST_TIMEOUT,
					),
				],
			],
			'sign.service.sign.protocol.signatureInfoProvider' => [
				'className' => Service\Sign\Protocol\SignatureInfoProvider::class,
				'constructorParams' => static fn() => [
					'protocolSignatureInfoService' => Service\Container::instance()->getProtocolSignatureInfoService(),
					'clientFactory' => new Service\Sign\Protocol\SignatureInfoClientFactory(
						apiEndpoint: Config\Storage::instance()->getApiEndpoint(),
					),
				],
			],
			'sign.service.sign.protocol.read' => [
				'className' => Service\Sign\Protocol\ProtocolReadService::class,
				'constructorParams' => static fn() => [
					'memberRepository' => Service\Container::instance()->getMemberRepository(),
					'signatureInfoProvider' => Service\Container::instance()->getProtocolSignatureInfoProvider(),
					'userService' => Service\Container::instance()->getUserService(),
					'memberService' => Service\Container::instance()->getMemberService(),
					'myCompanyService' => Service\Container::instance()->getCrmMyCompanyService(),
					'userRepository' => Service\Container::instance()->getUserRepository(),
				],
			],
			'sign.service.sign.protocol.availability' => [
				'className' => Service\Sign\Protocol\ProtocolAvailabilityService::class,
				'constructorParams' => static fn() => [
					'accessControllerFactory' => Service\Container::instance()->getAccessControllerFactory(),
				],
			],
			'sign.service.api.mobile' => [
				'className' => Service\Api\MobileService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
						'serializer' => new ItemPropertyJsonSerializer(),
					];
				},
			],
			'sign.service.api.external-sign-provider' => [
				'className' => Service\Api\B2e\ExternalSignProviderService::class,
				'constructorParams' => static fn() => [
					'api' => Service\Container::instance()->getApiService(),
				],
			],
			'sign.service.document.field' => [
				'className' => Service\Document\FieldService::class,
				'constructorParams' => static fn() => [
					'profileProvider' => Service\Container::instance()->getServiceProfileProvider(),
					'memberDynamicFieldProvider' => Service\Container::instance()->getMemberDynamicFieldProvider(),
					'crmFieldSelectorService' => Service\Container::instance()->getCrmFieldSelectorService(),
					'fieldAccessService' => Service\Container::instance()->getDocumentFieldAccessService(),
				],
			],
			'sign.service.document.fieldAccess' => [
				'className' => Service\Document\FieldAccessService::class,
				'constructorParams' => static fn() => [
					'accessControllerFactory' => Service\Container::instance()->getAccessControllerFactory(),
				],
			],
			'sign.service.sign.file.archive' => [
				'className' => Service\Sign\FileArchiveService::class,
			],
			'sign.service.sign.blank.archive' => [
				'className' => Service\Sign\BlankArchiveService::class,
				'constructorParams' => static fn() => [
					'fileArchiveService' => Service\Container::instance()->getSignFileArchiveService(),
				],
			],
			'sign.service.sign.blank.file' => [
				'className' => Service\Sign\BlankFileService::class,
			],
			'sign.service.sign.blank' => [
				'className' => Service\Sign\BlankService::class,
			],
			'sign.service.sign.document' => [
				'className' => Service\Sign\DocumentService::class,
			],
			'sign.service.pull' => [
				'className' => Service\PullService::class,
			],
			'sign.service.sign.block' => [
				'className' => Service\Sign\BlockService::class,
			],
			'sign.repository.member' => [
				'className' => Repository\MemberRepository::class,
			],
			'sign.repository.documentChat' => [
				'className' => Repository\DocumentChatRepository::class,
			],
			'sign.repository.membernode' => [
				'className' => Repository\MemberNodeRepository::class,
			],
			'sign.service.sign.document.agent' => [
				'className' =>  Service\Sign\DocumentAgentService::class,
			],
			'sign.service.integration.im.notification' => [
				'className' =>  Service\Integration\Im\NotificationService::class,
			],
			'sign.repository.file' => [
				'className' => Repository\FileRepository::class,
				// TODO: 'autowire' => true,
				'constructorParams' => static function() {
					return [
						'path' => 'sign_doc_projects',
					];
				},
			],
			'sign.service.mobile' => [
				'className' => Service\MobileService::class,
			],
			'sign.service.sign.member' => [
				'className' => Service\Sign\MemberService::class,
			],
			'sign.service.sign.document.filename' => [
				'className' => Service\Sign\DocumentFileNameService::class,
			],
			'sign.connector.field.factory' => [
				'className' => Connector\FieldConnectorFactory::class,
				'constructorParams' => static fn () => [
					'memberConnectorFactory' => Service\Container::instance()->getMemberConnectorFactory(),
					'fileRepository' => Service\Container::instance()->getFileRepository(),
					'documentRepository' => Service\Container::instance()->getDocumentRepository(),
				],
			],
			'sign.connector.member.factory' => [
				'className' => Connector\MemberConnectorFactory::class,
			],
			'sign.connector.document.factory' => [
				'className' => Connector\DocumentConnectorFactory::class,
			],
			'sign.accessibleItem.factory' => [
				'className' => \Bitrix\Sign\Factory\Access\AccessibleItemFactory::class,
			],
			'sign.repository.service_user' => [
				'className' => Repository\ServiceUserRepository::class,
			],
			'sign.service.api.b2e.user' => [
				'className' => Service\Api\B2e\UserService::class,
				'constructorParams' => static fn() => [
					'api' => Service\Container::instance()->getApiService(),
					'repository' =>  Service\Container::instance()->getServiceUserRepository(),
				],
			],
			'sign.service.api.member.webStatus' => [
				'className' => Service\Api\Member\WebStatusService::class,
				'constructorParams' => static fn() => [
					'api' => Service\Container::instance()->getApiService(),
				],
			],
			'sign.service.provider.profile' => [
				'className' => Service\Providers\ProfileProvider::class,
			],
			'sign.service.sign.member.user' => [
				'className' => Service\Sign\Member\UserService::class,
			],
			'sign.service.sign.url.generator' => [
				'className' => Service\Sign\UrlGeneratorService::class,
			],
			'sign.service.document.template' => [
				'className' => Service\Sign\Document\TemplateService::class,
			],
			'sign.service.api.b2e.providerFields' => [
				'className' => Service\Api\B2e\ProviderFieldsService::class,
				'constructorParams' => static fn() => [
					'api' => Service\Container::instance()->getApiService(),
				],
			],
			'sign.service.api.b2e.providerSchemes' => [
				'className' => Service\Api\B2e\ProviderSchemesService::class,
				'constructorParams' => static fn() => [
					'api' => Service\Container::instance()->getApiService(),
				],
			],
			'sign.service.api.b2e.providerCode' => [
				'className' => Service\Api\B2e\ProviderCodeService::class,
				'constructorParams' => static fn() => [
					'api' => Service\Container::instance()->getApiService(),
				],
			],
			'sign.service.sign.document.providerCode' => [
				'className' => Service\Sign\Document\ProviderCodeService::class,
			],
			'sign.service.sign.document.directorSigningGuard' => [
				'className' => Service\Sign\Document\DirectorSigningGuardService::class,
			],
			'sign.service.sign.document.companyInitiatedPartyPlan' => [
				'className' => Service\Sign\Document\CompanyInitiatedPartyPlanService::class,
				'constructorParams' => static fn() => [
					'manualFillingDecisionProvider' => Service\Container::instance()->getManualFillingDecisionProvider(),
				],
			],
			Contract\Document\ManualFillingDecisionProvider::class => [
				'className' => Service\Sign\Document\UnavailableManualFillingDecisionProvider::class,
			],
			'sign.callback.handler' => [
				'className' => Callback\Handler::class,
				'constructorParams' => static fn() => [
					'documentRepository' => Service\Container::instance()->getDocumentRepository(),
					'memberRepository' => Service\Container::instance()->getMemberRepository(),
				],
			],
			'sign.repository.region_document_type' => [
				'className' => Repository\RegionDocumentTypeRepository::class,
			],
			'sign.repository.user' => [
				'className' => Repository\UserRepository::class,
			],
			'sign.repository.legal_log' => [
				'className' => Repository\LegalLogRepository::class,
			],
			'sign.service.sign.legal_log' => [
				'className' => Service\Sign\LegalLogService::class,
				'constructorParams' => static fn() => [
					'logRepository' => Service\Container::instance()->getLegalLogRepository(),
					'userService' => Service\Container::instance()->getUserService(),
					'memberService' => Service\Container::instance()->getMemberService(),
				],
			],
			'sign.service.access.rolePermission' => [
				'constructor' => static function() {
					return \Bitrix\Main\Loader::includeModule('crm')
						? new \Bitrix\Sign\Access\Service\RolePermissionService()
						: null
					;
				},
			],
			'sign.access.service.access' => [
				'className' => AccessService::class,
			],
'sign.service.document.group' => [
				'className' => GroupService::class,
			],
			'sign.repository.required_field' => [
				'className' => Repository\RequiredFieldRepository::class,
			],
			'sign.repository.document.template' => [
				'className' => Repository\Document\TemplateRepository::class,
			],
			'sign.repository.signerslist' => [
				'className' => Repository\SignersList\SignersListRepository::class,
			],
			'sign.repository.signerslistuser' => [
				'className' => Repository\SignersList\SignersListUserRepository::class,
			],
			'sign.repository.signerslistuseroption' => [
				'className' => Repository\SignersList\SignersListUserOptionRepository::class,
			],
			Service\SignersListService::class => [
				'className' => Service\SignersListService::class,
			],
			Service\Sign\SignersList\AccessService::class => [
				'className' => Service\Sign\SignersList\AccessService::class,
				'constructorParams' => static function() {
					$container = Service\Container::instance();
					return [
						'signersListService' => $container->getSignersListService(),
						'accessControllerFactory' => $container->getAccessControllerFactory(),
					];
				},
			],
			SelectorSourceAccessService::class => [
				'className' => SelectorSourceAccessService::class,
				'constructorParams' => static function() {
					$container = Service\Container::instance();
					return [
						'signersListAccessService' => $container->getSignersListAccessService(),
						'documentRepository' => $container->getDocumentRepository(),
						'accessControllerFactory' => $container->getAccessControllerFactory(),
						'feature' => Config\Feature::instance(),
					];
				},
			],
			'sign.service.onboarding' => [
				'className' => Service\OnboardingService::class,
			],
			'sign.repository.document.group' => [
				'className' => Repository\Document\GroupRepository::class,
			],
			'sign.service.license' => [
				'className' => Service\LicenseService::class,
				'constructorParams' => static fn() => [
					'cacheManager' => Service\Container::instance()->getCacheManager(),
				],
			],
			'sign.service.b2e.tariffRestriction' => [
				'className' => Service\B2e\B2eTariffRestrictionService::class,
				'constructorParams' => static fn() => [
					'licenseService' => Service\Container::instance()->getLicenseService(),
				],
			],
			'sign.util.cache' => [
				'className' => Util\MainCache::class,
			],
			'sign.service.block.frontendBlock' => [
				'className' => Service\Sign\Block\FrontendBlockService::class,
			],
			'sign.service.integration.crm.myCompany' => [
				'className' => Service\Integration\Crm\MyCompanyService::class,
			],
			'sign.service.integration.crm.entity.relation' => [
				'className' => Service\Integration\Crm\EntityRelationService::class,
			],
			'sign.service.integration.crm.processType' => [
				'className' => Service\Integration\Crm\ProcessTypeService::class,
			],
			'sign.service.integration.bizproc.processCatalog' => [
				'className' => Service\Integration\Bizproc\ProcessCatalogService::class,
			],
			'sign.repository.process.launch' => [
				'className' => Repository\Process\LaunchRepository::class,
			],
			'sign.service.process.launch' => [
				'className' => Service\Process\LaunchService::class,
				'constructorParams' => static fn() => [
					'launchRepository' => Service\Container::instance()->getProcessLaunchRepository(),
				],
			],
			'sign.service.process.running' => [
				'className' => Service\Process\RunningProcessService::class,
				'constructorParams' => static fn() => [
					'launchRepository' => Service\Container::instance()->getProcessLaunchRepository(),
					'processTypeService' => Service\Container::instance()->getCrmProcessTypeService(),
					'documentRepository' => Service\Container::instance()->getDocumentRepository(),
				],
			],
			'sign.service.provider.memberDynamic' => [
				'className' => Service\Providers\MemberDynamicFieldInfoProvider::class,
			],
			'sign.repository.fieldValue' => [
				'className' => Repository\FieldValueRepository::class,
			],
			'sign.service.integration.humanresources.hcmlink' => [
				'className' => Service\Integration\HumanResources\HcmLinkService::class,
			],
			'sign.service.integration.humanresources.hcmlink.field' => [
				'className' => Service\Integration\HumanResources\HcmLinkFieldService::class,
			],
			'sign.service.integration.humanresources.hcmlink.signedFile' => [
				'className' => Service\Integration\HumanResources\HcmLinkSignedFileService::class,
			],
			'sign.service.integration.humanresources.hcmlink.monitoringPresenter' => [
				'className' => Service\Integration\HumanResources\HcmLinkMonitoringPresenter::class,
			],
			'sign.service.integration.humanresources.node' => [
				'className' => Service\Integration\HumanResources\NodeService::class,
			],
			'sign.service.provider.legal' => [
				'className' => Service\Providers\LegalInfoProvider::class,
			],
			'sign.service.sign.permissions' => [
				'className' => Service\Sign\PermissionsService::class,
			],
			'sign.service.b2e.myDocumentsGrid.data' => [
				'className' => Service\B2e\MyDocumentsGrid\DataService::class,
				'constructorParams' => static fn() => [
					'handedOutDataService' => Service\Container::instance()
						->getMyDocumentsGridHandedOutDataService(),
				],
			],
			'sign.service.b2e.myDocument.event' => [
				'className' => Service\B2e\MyDocumentsGrid\EventService::class,
			],
			'sign.service.tour' => [
				'className' => Service\Tour::class,
			],
			'sign.service.b2e.myDocumentsGrid.actionStatus' => [
				'className' => Service\B2e\MyDocumentsGrid\ActionStatusService::class,
			],
			'sign.service.b2e.myDocumentsGrid.signedFile' => [
				'className' => Service\B2e\MyDocumentsGrid\SignedFileService::class,
			],
			'sign.service.b2e.myDocumentsGrid.handedOutData' => [
				'className' => Service\B2e\MyDocumentsGrid\HandedOutDataService::class,
				'constructorParams' => static fn() => [
					'issuedRecordService' => Service\Container::instance()->getHandOutIssuedRecordService(),
					'userService' => Service\Container::instance()->getUserService(),
				],
			],
			'sign.service.b2e.myDocuments.bulkDownload' => [
				'className' => Service\B2e\MyDocuments\BulkDownloadService::class,
			],
			'sign.service.preset.templates' => [
				'className' => Service\Sign\PresetTemplatesService::class,
			],
			'sign.service.placeholder.fieldAlias' => [
				'className' => Service\Placeholder\FieldAlias\FieldAliasService::class,
			],
			'sign.service.placeholder.aliasRoleResolver' => [
				'className' => Service\Placeholder\FieldAlias\AliasRoleResolver::class,
			],
			'sign.service.placeholder.restriction' => [
				'className' => Service\Placeholder\Restriction\PlaceholderRestrictionService::class,
			],
			'sign.service.placeholder.scenarioContextFactory' => [
				'className' => Service\Placeholder\Restriction\ScenarioContextFactory::class,
			],
			'sign.service.placeholder.brokenAliasResolver' => [
				'className' => Service\Placeholder\Restriction\BrokenAliasResolver::class,
			],
			'sign.service.placeholder.block' => [
				'className' => Service\Sign\PlaceholderBlockService::class,
				'constructorParams' => static fn() => [
					'blankService' => Service\Container::instance()->getSignBlankService(),
				],
			],
			'sign.repository.access.userModel' => [
				'className' => UserModelRepository::class,
			],
			'sign.access.controller.factory' => [
				'className' => \Bitrix\Sign\Access\AccessController\AccessControllerFactory::class,
			],
			'sign.repository.document.templateFolder' => [
				'className' => Repository\Document\TemplateFolderRepository::class,
			],
			'sign.repository.document.templateGrid' => [
				'className' => Repository\Grid\TemplateGridRepository::class,
			],
			'sign.repository.document.templateFolderRelation' => [
				'className' => Repository\Document\TemplateFolderRelationRepository::class,
			],
			'sign.repository.document.safeFolder' => [
				'className' => Repository\Document\SafeFolderRepository::class,
			],
			'sign.repository.document.safeFolderRelation' => [
				'className' => Repository\Document\SafeFolderRelationRepository::class,
			],
			'sign.service.document.safeFolder' => [
				'className' => Service\Sign\Document\SafeFolderService::class,
			],
			'sign.service.document.safe.access' => [
				'className' => Service\Sign\Document\Safe\AccessService::class,
			],
			'sign.service.document.safe.list' => [
				'className' => Service\Sign\Document\Safe\ListService::class,
			],
			'sign.service.document.safe.folderAggregate' => [
				'className' => Service\Sign\Document\Safe\SafeFolderAggregateService::class,
			],
			'sign.service.document.templateFolder' => [
				'className' => Service\Sign\Document\TemplateFolderService::class,
			],
			'sign.service.document.template.access' => [
				'className' => Service\Sign\Document\Template\AccessService::class,
			],
			'sign.service.document.template.templateFolderRelation' => [
				'className' => Service\Sign\Document\Template\TemplateFolderRelationService::class,
			],
			'sign.service.document.template.blankDownload' => [
				'className' => Service\Sign\Document\Template\BlankDownloadService::class,
			],
			'sign.service.document.template.usage' => [
				'className' => Service\Sign\Document\Template\UsageService::class,
			],
			'sign.service.document.template.usagePlaceFinder' => [
				'className' => Service\Sign\Document\Template\Usage\BizprocPlaceFinder::class,
			],
			'sign.service.sign.document.signUntil' => [
				'className' => Service\Sign\Document\SignUntilService::class,
			],
			'sign.service.localizedError' => [
				'className' => Service\LocalizedErrorService::class,
			],
			'sign.service.provider.visibility' => [
				'className' => Service\Providers\ProviderVisibilityService::class,
			],
			'sign.service.document.placeholder.placeholderCache' => [
				'className' => Service\Document\Placeholder\PlaceholderCacheService::class,
				'constructorParams' => static fn() => [
					'cacheManager' => Service\Container::instance()->getCacheManager(),
				],
			],
			'sign.service.document.placeholder.placeholderCollector' => [
				'className' => Service\Document\Placeholder\PlaceholderCollectorService::class,
			],
			'sign.repository.grid.placeholder' => [
				'className' => Repository\Grid\PlaceholderRepository::class,
			],
			'sign.service.api.b2e.company' => [
				'className' => Service\Api\B2e\CompanyService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
						'serializer' => new ItemPropertyJsonSerializer(),
					];
				},
			],
			Service\Api\B2e\CompanyProviderStateService::class => [
				'className' => Service\Api\B2e\CompanyProviderStateService::class,
				'constructorParams' => static function() {
					return [
						'api' => Service\Container::instance()->getApiService(),
						'serializer' => new ItemPropertyJsonSerializer(),
					];
				},
			],
			'sign.service.b2e.company' => [
				'className' => Service\B2e\CompanyService::class,
				'constructorParams' => static function() {
					return [
						'apiCompanyService' => Service\Container::instance()->getApiCompanyService(),
						'companyProviderStateService' => ServiceLocator::getInstance()->get(
							Service\Api\B2e\CompanyProviderStateService::class,
						),
					];
				},
			],
			Service\B2e\GoskeyReplacement\TargetResolver::class => [
				'className' => Service\B2e\GoskeyReplacement\TargetResolver::class,
			],
			Service\B2e\GoskeyReplacement\PassService::class => [
				'className' => Service\B2e\GoskeyReplacement\PassService::class,
				'constructorParams' => static function() {
					$container = Service\Container::instance();
					$locator = ServiceLocator::getInstance();

					return [
						'documentRepository' => $container->getDocumentRepository(),
						'companyService' => $container->getCompanyService(),
						'targetResolver' => $locator->get(Service\B2e\GoskeyReplacement\TargetResolver::class),
						'companyReplacementService' => $locator->get(
							Service\B2e\GoskeyReplacement\CompanyReplacementService::class,
						),
						'myCompanyService' => $container->getCrmMyCompanyService(),
					];
				},
			],
			Service\B2e\GoskeyReplacement\CompanyReplacementService::class => [
				'className' => Service\B2e\GoskeyReplacement\CompanyReplacementService::class,
				'constructorParams' => static function() {
					$container = Service\Container::instance();

					return [
						'documentRepository' => $container->getDocumentRepository(),
						'memberRepository' => $container->getMemberRepository(),
						'requiredFieldRepository' => $container->getRequiredFieldRepository(),
						'legalLogService' => $container->getLegalLogService(),
					];
				},
			],
		],
	],
	'service.new.ui' => ['value' => true],
	'ui.entity-selector' => [
		'value' => [
			'entities' => [
				[
					'entityId' => 'sign-mycompany',
					'provider' => [
						'moduleId' => 'sign',
						'className' => \Bitrix\Sign\Integration\Ui\EntitySelector\MyCompanyDataProvider::class,
					],
				],
				[
					'entityId' => 'sign-document',
					'options' => [
						'dynamicLoad' => true,
						'dynamicSearch' => true,
					],
					'provider' => [
						'moduleId' => 'sign',
						'className' => \Bitrix\Sign\Integration\Ui\EntitySelector\SignRecentDocumentProvider::class,
					],
				],
				[
					'entityId' => 'signers-list',
					'options' => [
						'dynamicLoad' => true,
						'dynamicSearch' => true,
					],
					'provider' => [
						'moduleId' => 'sign',
						'className' => \Bitrix\Sign\Integration\Ui\EntitySelector\SignersListsProvider::class,
					],
				],
				[
					'entityId' => 'sign-template',
					'options' => [
						'dynamicLoad' => true,
						'dynamicSearch' => true,
					],
					'provider' => [
						'moduleId' => 'sign',
						'className' => \Bitrix\Sign\Integration\Ui\EntitySelector\TemplateProvider::class,
					],
				],
				[
					'entityId' => 'sign-fired-user',
					'provider' => [
						'moduleId' => 'sign',
						'className' => \Bitrix\Sign\Integration\Ui\EntitySelector\FiredUserProvider::class,
					],
				],
			],
			'extensions' => ['sign.entity-selector'],
		],
	],
	'userField' => [
		'value' => [
			'access' => '\\Bitrix\\Sign\\UserFields\\UserFieldAccess',
		],
	],
];
