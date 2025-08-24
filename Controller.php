<?php

namespace baitap;

require_once __DIR__ . '/Service.php';
require_once __DIR__ . '/Model.php';

use Throwable;

class Controller
{
    private Service $service;

    public function __construct(Service $service)
    {
        $this->service = $service;
    }

    /**
     * $action: tên hành động (list, getPersonById, create, update, delete)
     * $data: dữ liệu đầu vào (mảng từ JSON hoặc id)
     * $page, $limit: dùng cho phân trang
     */
    public function handleRequest(string $action, $data = null, int $page = null, int $limit = null): void
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            switch ($action) {
                case 'list': {
                    $page  = $page ?? 1;
                    $limit = $limit ?? 10;

                    $data = $this->service->getAllPersons($page, $limit);
                    http_response_code(200);
                    echo json_encode($data);
                    break;
                }

                case 'create': {
                    $person = $this->service->createPerson(
                        $data['name'],
                        $data['gender'],
                        $data['dob']
                    );
                    http_response_code(201);
                    echo json_encode($person);
                    break;
                }

                case 'update': {
                    $person = $this->service->updatePerson(
                        $data['id'],
                        $data['name'],
                        $data['gender'],
                        $data['dob']
                    );
                    http_response_code(200);
                    echo json_encode($person);
                    break;
                }

                case 'getPersonById': {
                    $person = $this->service->getPersonById($data);
                    http_response_code(200);
                    echo json_encode($person);
                    break;
                }

                case 'delete': {
                    $ok = $this->service->deletePerson($data);
                    http_response_code(200);
                    echo json_encode(['success' => $ok]);
                    break;
                }

                case 'countPage': {
                    $limit = $limit ?? 10;
                    $data = $this->service->countPage($limit);
                    http_response_code(200);
                    echo json_encode($data);
                    break;
                }

                default: {
                    http_response_code(400);
                    echo json_encode(['error' => 'Invalid action']);
                }
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'error' => $e->getMessage()
            ]);
        }
    }
}
