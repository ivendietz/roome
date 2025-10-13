import type {Room} from "@/types/Room";

export type Team = {
    id: number;
    name: string;
    place: string;
    created_at: string;
    updated_at: string;
}

export type TeamWithRoom = Team & {
    room?: Room;
}
