import type {Team} from "@/types/Team";

export type Room = {
    id: number;
    name: string;
    max_capacity: number;
    is_active: boolean;
    can_set_custom_place: boolean;
    created_at: string;
    updated_at: string;
}

export type RoomWithTeams = Room & {
    teams: Team[];
}
